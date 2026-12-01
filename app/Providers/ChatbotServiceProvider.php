<?php

namespace App\Providers;

use App\Http\Middleware\EnsureChatbotEnabled;
use App\Http\Middleware\InjectChatbotWidget;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ChatbotServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app['router']->aliasMiddleware('chatbot.enabled', EnsureChatbotEnabled::class);

        // Lewat Kernel (bukan router langsung) supaya tidak tertimpa sinkronisasi middleware Laravel 11.
        $this->app->make(Kernel::class)->appendMiddlewareToGroup('web', InjectChatbotWidget::class);

        Route::group([], base_path('routes/chatbot.php'));
    }
}
