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
                'temperature' => 0.2,
            ];
            if (!empty($cfg['reasoning_effort'])) {
                $payload['reasoning_effort'] = $cfg['reasoning_effort'];
            }
            if ($tools) {
                $payload['tools']       = $tools;
                $payload['tool_choice'] = 'auto';
            }

            // Maks. 2 percobaan per provider: model kadang salah format saat memanggil alat
            // (Groq: 400 "tool_use_failed"), jawabannya kosong karena token habis dipakai "berpikir",
            // atau server sesaat error. Itu bukan alasan memutus provider berpuluh menit.
            for ($try = 1; $try <= 2; $try++) {
                try {
                    $res = Http::withToken($cfg['key'])
                        ->acceptJson()
                        ->timeout(config('chatbot.limits.timeout'))
                        ->post(rtrim($cfg['base_url'], '/') . '/chat/completions', $payload);
                } catch (ConnectionException $e) {
                    $this->cooldown($name, 60, 'connection: ' . $e->getMessage());
                    continue 2;
                }

                $status = $res->status();

                if ($res->successful()) {
                    $message = $res->json('choices.0.message');
                    $empty   = !is_array($message) || (trim((string) ($message['content'] ?? '')) === '' && empty($message['tool_calls']));
                    if (!$empty) {
                        return ['message' => $this->clean($message), 'provider' => $name];
                    }
                    if ($try === 1) {
                        // jawaban kosong (biasanya token habis untuk berpikir): ulangi dengan ruang lebih lega & berpikir ringan
                        $payload['max_tokens'] = (int) $payload['max_tokens'] * 2;
                        if (isset($payload['reasoning_effort'])) {
                            $payload['reasoning_effort'] = 'low';
                        }
                        continue;
                    }
                    $this->cooldown($name, 30, 'respons kosong');
                    continue 2;
                }

                $body = (string) $res->body();
                $toolFail = $status === 400 && (str_contains($body, 'tool_use_failed') || str_contains($body, 'failed_generation'));

                if ($try === 1 && ($toolFail || $status >= 500)) {
                    $payload['temperature'] = 0;   // pemanggilan alat lebih disiplin
                    usleep(250000);
                    continue;
                }

                if ($status === 429) {
                    $wait = (int) $res->header('Retry-After');
                    $this->cooldown($name, $wait > 0 ? min($wait, 900) : 90, '429 rate limit');
                } elseif ($status >= 500 || $toolFail) {
                    $this->cooldown($name, 30, "HTTP $status");
                } elseif ($status === 400) {
                    $this->cooldown($name, 120, 'HTTP 400 ' . mb_substr($body, 0, 200));
                } else {
                    // 401/403/404: salah key / model tidak ada
                    $this->cooldown($name, 600, "HTTP $status " . mb_substr($body, 0, 200));
                }
                continue 2;
            }
        }

        throw new ChatbotUnavailable('Semua provider AI sedang tidak tersedia.');
    }

    /**
     * Buang field tambahan (reasoning, refusal, annotations, ...) dari pesan model sebelum dikirim balik
     * sebagai riwayat; sebagian provider menolaknya. tool_calls dibiarkan utuh (Gemini butuh field ekstra di sana).
     */
    protected function clean(array $message): array
    {
        $out = ['role' => 'assistant', 'content' => $message['content'] ?? null];
        if (!empty($message['tool_calls'])) {
            $out['tool_calls'] = $message['tool_calls'];
        }

        return $out;
    }

    protected function cooldown(string $provider, int $seconds, string $why): void
    {
        Cache::put("chatbot:cooldown:$provider", true, $seconds);
        Log::warning("[chatbot] provider $provider dilewati {$seconds}s ($why)");
    }
}
