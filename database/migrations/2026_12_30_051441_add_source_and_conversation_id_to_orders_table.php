<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('source')
                ->default('website')
                ->after('organization_id');

            $table->foreignId('conversation_id')
                ->nullable()
                ->after('source')
                ->constrained('conversations')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['conversation_id']);
            $table->dropColumn(['source', 'conversation_id']);
        });
    }
};