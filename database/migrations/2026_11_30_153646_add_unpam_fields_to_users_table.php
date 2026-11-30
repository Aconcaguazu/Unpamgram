<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim', 15)->unique()->after('id');
            $table->string('username', 30)->unique()->after('name');
            $table->string('prodi')->after('username');
            $table->string('avatar')->nullable()->after('prodi');
            $table->text('bio')->nullable()->after('avatar');
            $table->string('otp_code', 6)->nullable()->after('password');
            $table->timestamp('otp_expires_at')->nullable()->after('otp_code');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nim', 'username', 'prodi', 'avatar', 'bio', 'otp_code', 'otp_expires_at']);
        });
    }
};