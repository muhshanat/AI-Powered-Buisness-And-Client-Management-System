
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE conversations
            MODIFY status ENUM('open', 'pending', 'closed')
            NOT NULL DEFAULT 'open'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE conversations
            MODIFY status ENUM('open', 'closed')
            NOT NULL DEFAULT 'open'
        ");
    }
};
