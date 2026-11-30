<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Direct Messages antar Mahasiswa
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            $table->text('body')->nullable();
            $table->string('attachment')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // 2. Reels (Video / Foto Vertikal)
        Schema::create('reels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('media_path');
            $table->string('media_type', 10)->default('video'); // video | image
            $table->text('caption')->nullable();
            $table->unsignedInteger('likes_count')->default(0);
            $table->timestamps();
        });

        // 3. Notifikasi Aktivitas (Like, Comment, Follow)
        Schema::create('user_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // penerima
            $table->foreignId('actor_id')->constrained('users')->cascadeOnDelete(); // pelaku
            $table->string('type', 20); // like | comment | follow
            $table->foreignId('post_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
        Schema::dropIfExists('reels');
        Schema::dropIfExists('messages');
    }
};