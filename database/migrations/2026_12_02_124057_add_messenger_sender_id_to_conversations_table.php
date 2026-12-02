
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->string('messenger_sender_id')->nullable()->after('customer_phone');

            $table->unique(
                ['organization_id', 'channel', 'messenger_sender_id'],
                'conversations_messenger_sender_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropUnique('conversations_messenger_sender_unique');
            $table->dropColumn('messenger_sender_id');
        });
    }
};
