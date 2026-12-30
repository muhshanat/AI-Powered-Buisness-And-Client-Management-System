<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organization_ai_settings', function (Blueprint $table) {
            $table->string('provider_mode')
                ->default('auto')
                ->after('provider');
        });
    }

    public function down(): void
    {
        Schema::table('organization_ai_settings', function (Blueprint $table) {
            $table->dropColumn('provider_mode');
        });
    }
};