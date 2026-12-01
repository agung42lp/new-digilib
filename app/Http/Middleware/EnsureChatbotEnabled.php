<?php

namespace App\Http\Middleware;

use App\Support\Chatbot;
use Closure;
use Illuminate\Http\Request;

/** Endpoint chatbot hanya hidup bila saklar & role pengguna diizinkan (.env). */
class EnsureChatbotEnabled
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(Chatbot::enabledFor($request->user()), 404);

        return $next($request);
    }
}
