<?php

namespace App\Http\Middleware;

use App\Support\Chatbot;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Menyisipkan widget chat tepat sebelum </body> pada halaman HTML anggota
 * (atau staf, bila role-nya dinyalakan). Karena disisipkan otomatis, desain/layout
 * halaman boleh berubah tanpa perlu mengedit view satu per satu.
 * Saat chatbot mati untuk role tersebut, middleware ini tidak melakukan apa-apa.
 */
class InjectChatbotWidget
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            if (!$request->isMethod('GET') || $request->expectsJson() || $request->ajax()) {
                return $response;
            }
            if (!$response instanceof Response || $response->getStatusCode() !== 200) {
                return $response;
            }

            $user = $request->user();
            if (!Chatbot::enabledFor($user)) {
                return $response;
            }

            $route = optional($request->route())->getName() ?? '';
            $area  = Chatbot::isStaff($user) ? 'admin.' : 'user.';
            if (!str_starts_with($route, $area) || in_array($route, config('chatbot.exclude_routes', []), true)) {
                return $response;
            }

            $type = $response->headers->get('Content-Type', 'text/html');
            $html = $response->getContent();
            if (!str_contains((string) $type, 'text/html') || !is_string($html) || str_contains($html, 'id="cbw-root"')) {
                return $response;
            }

            $pos = strripos($html, '</body>');
            if ($pos === false) {
                return $response;
            }

            $widget = view('chatbot.widget', [
                'isStaff' => Chatbot::isStaff($user),
                'first'   => strtok((string) $user->name, ' ') ?: 'Sahabat',
            ])->render();

            $response->setContent(substr($html, 0, $pos) . $widget . substr($html, $pos));
        } catch (\Throwable $e) {
            report($e); // widget gagal tidak boleh merusak halaman
        }

        return $response;
    }
}
