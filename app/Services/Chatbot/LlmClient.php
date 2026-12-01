<?php

namespace App\Services\Chatbot;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Klien LLM generik berformat OpenAI-compatible (chat/completions + tool calling).
 * Gemini, Groq, dan OpenRouter semuanya punya endpoint seperti ini, jadi
 * ganti/menambah provider cukup lewat config/.env — tanpa ubah kode.
 */
class LlmClient
{
    /** Provider yang punya API key, urut sesuai prioritas. */
    public function providers(): array
    {
        $out = [];
        foreach (config('chatbot.providers', []) as $name) {
            $cfg = config("chatbot.provider_config.$name");
            if (is_array($cfg) && !empty($cfg['key'])) {
                $out[$name] = $cfg;
            }
        }
        return $out;
    }

    public function hasProvider(): bool
    {
        return $this->providers() !== [];
    }

    /**
     * @return array{message: array, provider: string}
     * @throws ChatbotUnavailable
     */
    public function complete(array $messages, array $tools = []): array
    {
        foreach ($this->providers() as $name => $cfg) {
            if (Cache::has("chatbot:cooldown:$name")) {
                continue;
            }

            $payload = [
                'model'       => $cfg['model'],
                'messages'    => $messages,
                'max_tokens'  => config('chatbot.limits.max_tokens'),
                'temperature' => 0.3,
            ];
            if (!empty($cfg['reasoning_effort'])) {
                $payload['reasoning_effort'] = $cfg['reasoning_effort'];
            }
            if ($tools) {
                $payload['tools']       = $tools;
                $payload['tool_choice'] = 'auto';
            }

            try {
                $res = Http::withToken($cfg['key'])
                    ->acceptJson()
                    ->timeout(config('chatbot.limits.timeout'))
                    ->post(rtrim($cfg['base_url'], '/') . '/chat/completions', $payload);
            } catch (ConnectionException $e) {
                $this->cooldown($name, 60, 'connection: ' . $e->getMessage());
                continue;
            }

            if ($res->successful()) {
                $message = $res->json('choices.0.message');
                if (is_array($message)) {
                    return ['message' => $message, 'provider' => $name];
                }
                $this->cooldown($name, 60, 'respons kosong');
                continue;
            }

            $status = $res->status();
            if ($status === 429) {
                $wait = (int) $res->header('Retry-After');
                $this->cooldown($name, $wait > 0 ? min($wait, 900) : 120, '429 rate limit');
            } elseif ($status >= 500) {
                $this->cooldown($name, 60, "HTTP $status");
            } else {
                // 400/401/403/404: biasanya salah key / model / provider tidak dukung tools
                $this->cooldown($name, 600, "HTTP $status " . mb_substr((string) $res->body(), 0, 200));
            }
        }

        throw new ChatbotUnavailable('Semua provider AI sedang tidak tersedia.');
    }

    protected function cooldown(string $provider, int $seconds, string $why): void
    {
        Cache::put("chatbot:cooldown:$provider", true, $seconds);
        Log::warning("[chatbot] provider $provider dilewati {$seconds}s ($why)");
    }
}
