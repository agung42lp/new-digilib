<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Services\Chatbot\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ChatbotController extends Controller
{
    public function history(Request $request): JsonResponse
    {
        $messages = ChatMessage::where('user_id', $request->user()->id)
            ->latest('id')->limit(20)->get()->reverse()->values()
            ->map(fn ($m) => [
                'role'    => $m->role,
                'content' => $m->content,
                'cards'   => $m->meta['cards'] ?? [],
            ]);

        return response()->json(['messages' => $messages]);
    }

    /** Token CSRF segar untuk halaman yang dibiarkan terbuka lama (mencegah error 419 saat mengirim pesan). */
    public function token(): JsonResponse
    {
        return response()->json(['token' => csrf_token()]);
    }

    public function message(Request $request, ChatbotService $bot): JsonResponse
    {
        $data = $request->validate([
            'message' => 'required|string|max:' . (int) config('chatbot.limits.max_input_chars'),
        ]);
        $text = trim(preg_replace('/\s+/u', ' ', $data['message']));
        if ($text === '') {
            return response()->json(['message' => 'Pesan kosong.'], 422);
        }

        $user   = $request->user();
        $minKey = "chatbot:m:{$user->id}";
        $dayKey = "chatbot:d:{$user->id}";

        if (RateLimiter::tooManyAttempts($minKey, (int) config('chatbot.limits.per_minute'))) {
            $s = RateLimiter::availableIn($minKey);
            return response()->json(['message' => "Pelan-pelan ya, coba lagi dalam {$s} detik."], 429);
        }
        if (RateLimiter::tooManyAttempts($dayKey, (int) config('chatbot.limits.per_day'))) {
            return response()->json(['message' => 'Batas pesan harian tercapai. Coba lagi besok ya.'], 429);
        }
        RateLimiter::hit($minKey, 60);
        RateLimiter::hit($dayKey, 86400);

        try {
            $result = $bot->ask($user, $text);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Asisten sedang bermasalah. Coba lagi sebentar lagi.'], 500);
        }

        ChatMessage::create(['user_id' => $user->id, 'role' => 'user', 'content' => $text]);
        ChatMessage::create([
            'user_id' => $user->id,
            'role'    => 'assistant',
            'content' => $result['reply'],
            'meta'    => ['cards' => $result['cards'], 'provider' => $result['provider'], 'degraded' => $result['degraded']],
        ]);

        return response()->json([
            'reply'    => $result['reply'],
            'cards'    => $result['cards'],
            'degraded' => $result['degraded'],
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        ChatMessage::where('user_id', $request->user()->id)->delete();

        return response()->json(['ok' => true]);
    }
}
