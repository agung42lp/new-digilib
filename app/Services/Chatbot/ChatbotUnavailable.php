<?php

namespace App\Services\Chatbot;

use RuntimeException;

/** Semua provider AI gagal / kena limit / belum dikonfigurasi. */
class ChatbotUnavailable extends RuntimeException
{
}
