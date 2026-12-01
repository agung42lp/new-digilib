<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        \Illuminate\Auth\Notifications\ResetPassword::toMailUsing(function ($notifiable, string $token) {
            $url = url(route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()], false));
            return (new \Illuminate\Notifications\Messages\MailMessage)
                ->subject('Atur ulang password DigiLib')
                ->greeting('Halo ' . $notifiable->name . ',')
                ->line('Kami menerima permintaan untuk mengatur ulang password akunmu.')
                ->action('Atur Ulang Password', $url)
                ->line('Tautan ini berlaku 60 menit. Abaikan email ini jika kamu tidak memintanya.')
                ->salutation('Salam, Perpustakaan DigiLib');
        });

        /**
         * Inject sidebar badge counts ke semua view admin.
         *
         * Dibungkus try/catch agar app tidak crash saat migration
         * belum dijalankan (tabel belum ada) — bug utama yang menyebabkan
         * SQLSTATE[42S02]: Table 'perpustakaan.book_proposals' doesn't exist.
         */
        View::composer('layouts.admin', function ($view) {
            try {
                $proposalPending = \App\Models\BookProposal::pending()->count();
            } catch (\Throwable $e) {
                $proposalPending = 0;
            }

            try {
                $myProposalPending = auth()->check()
                    ? \App\Models\BookProposal::where('user_id', auth()->id())
                        ->pending()->count()
                    : 0;
            } catch (\Throwable $e) {
                $myProposalPending = 0;
            }

            try {
                $pendingBorrowCount = \App\Models\Borrowing::whereIn('status', ['pending', 'returning'])->count();
            } catch (\Throwable $e) {
                $pendingBorrowCount = 0;
            }

            try {
                $bellItems = \App\Models\Borrowing::with(['user:id,name', 'book:id,title'])
                    ->whereIn('status', ['pending', 'returning'])->latest()->take(5)->get();
            } catch (\Throwable $e) {
                $bellItems = collect();
            }

            $view->with(compact('proposalPending', 'myProposalPending', 'pendingBorrowCount', 'bellItems'));
        });
    }
}
