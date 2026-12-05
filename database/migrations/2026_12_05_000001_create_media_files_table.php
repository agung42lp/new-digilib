<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tempat menyimpan gambar unggahan (sampul buku, avatar) saat disk server tidak permanen
 * (mis. Vercel). Dipakai hanya bila UPLOADS_DISK=database.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('media_files')) {
            return;
        }

        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->string('path', 191)->unique();
            $table->string('mime', 100);
            $table->unsignedInteger('size')->default(0);
            $table->longText('data'); // base64
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_files');
    }
};
