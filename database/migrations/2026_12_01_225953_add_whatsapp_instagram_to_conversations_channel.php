<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->enum('channel', [
                'website',
                'facebook',
                'whatsapp',
                'instagram',
            ])->default('website')->change();
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->enum('channel', [
                'website',
                'facebook',
            ])->default('website')->change();
        });
    }
};
