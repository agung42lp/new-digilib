<?php

/**
 * Konfigurasi Chatbot Perpustakaan.
 *
 * CARA NYALA/MATI (cukup ubah .env, lalu `php artisan config:clear`):
 *   CHATBOT_ENABLED=true|false          -> saklar utama (false = widget & endpoint hilang total)
 *   CHATBOT_ROLES=user                  -> hanya customer (default)
 *   CHATBOT_ROLES=user,admin,petugas    -> nyalakan juga untuk admin & petugas
 */

$list = fn (string $value): array => array_values(array_filter(array_map(
    fn ($v) => strtolower(trim($v)),
    explode(',', $value)
)));

// Nama model yang sudah dimatikan penyedia -> penggantinya. Dipakai supaya .env lama
// (yang masih menyebut model mati) tidak membuat chatbot diam-diam jatuh ke mode cadangan.
$retired = [
    'gemini-2.5-flash-lite'   => 'gemini-3.5-flash-lite',
    'gemini-2.5-flash'        => 'gemini-3.5-flash-lite',
    'gemini-2.0-flash'        => 'gemini-3.5-flash-lite',
    'gemini-2.0-flash-lite'   => 'gemini-3.5-flash-lite',
    'llama-3.3-70b-versatile' => 'openai/gpt-oss-120b',
    'llama-3.1-8b-instant'    => 'openai/gpt-oss-20b',
];
$model = fn (?string $value): ?string => $retired[$value] ?? $value;

$groqModel = $model(env('GROQ_MODEL', 'openai/gpt-oss-120b'));

return [

    'enabled' => filter_var(env('CHATBOT_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    'roles' => $list((string) env('CHATBOT_ROLES', 'user')),

    // Urutan = prioritas. Kalau satu kena limit/error, otomatis lanjut ke berikutnya.
    // Provider tanpa API key otomatis dilewati.
    'providers' => $list((string) env('CHATBOT_PROVIDERS', 'gemini,groq,openrouter')),

    'provider_config' => [
        'gemini' => [
            'base_url' => 'https://generativelanguage.googleapis.com/v1beta/openai',
            'key'      => env('GEMINI_API_KEY'),
            'model'    => $model(env('GEMINI_MODEL', 'gemini-3.5-flash-lite')),
        ],
        'groq' => [
            'base_url' => 'https://api.groq.com/openai/v1',
            'key'      => env('GROQ_API_KEY'),
            'model'    => $groqModel,
            // gpt-oss itu model "berpikir": tingkat berpikir menentukan ketepatan memilih alat.
            // low = hemat token, medium = seimbang (default), high = paling teliti tapi boros. Isi "off" untuk mematikan.
            'reasoning_effort' => str_contains((string) $groqModel, 'gpt-oss')
                ? (strtolower((string) env('GROQ_REASONING', 'medium')) === 'off' ? null : env('GROQ_REASONING', 'medium'))
                : null,
        ],
        'openrouter' => [
            'base_url' => 'https://openrouter.ai/api/v1',
            'key'      => env('OPENROUTER_API_KEY'),
            'model'    => env('OPENROUTER_MODEL', 'meta-llama/llama-3.3-70b-instruct:free'),
        ],
    ],

    'limits' => [
        'per_minute'       => (int) env('CHATBOT_PER_MINUTE', 8),   // pesan / menit / user
        'per_day'          => (int) env('CHATBOT_PER_DAY', 60),     // pesan / hari / user
        'history'          => 8,     // jumlah pesan terakhir yang dikirim ke model
        'max_tokens'       => (int) env('CHATBOT_MAX_TOKENS', 1500),
        'max_input_chars'  => 500,
        'timeout'          => (int) env('CHATBOT_TIMEOUT', 20),
        'max_tool_rounds'  => 3,
    ],

    'library' => [
        'name'         => env('APP_NAME', 'Perpustakaan Digital'),
        'fine_per_day' => 2000,   // harus sama dengan Borrowing::calculateFine()
        'max_active'   => 3,      // harus sama dengan batas di User\BorrowingController
    ],

    'accent' => env('CHATBOT_ACCENT', '#0a7f8c'),

    // Halaman yang TIDAK diberi widget (mis. halaman cetak)
    'exclude_routes' => ['user.borrow.receipt', 'user.borrow.return-receipt'],
];
