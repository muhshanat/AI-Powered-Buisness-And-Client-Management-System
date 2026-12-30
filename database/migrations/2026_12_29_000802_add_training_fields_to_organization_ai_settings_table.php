<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('organization_ai_settings', function (Blueprint $table) {
        $table->string('assistant_name')->nullable();
        $table->text('welcome_message')->nullable();
        $table->text('instructions')->nullable();
        $table->string('response_language')->default('auto');
    });
}

public function down(): void
{
    Schema::table('organization_ai_settings', function (Blueprint $table) {
        $table->dropColumn([
            'assistant_name',
            'welcome_message',
            'instructions',
            'response_language',
        ]);
    });
}

};
