<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE orders
            MODIFY COLUMN status
            ENUM(
                'menunggu',
                'diproses',
                'siap',
                'selesai',
                'dibatalkan'
            )
            NOT NULL
            DEFAULT 'menunggu'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE orders
            MODIFY COLUMN status
            ENUM(
                'selesai',
                'dibatalkan'
            )
            NOT NULL
            DEFAULT 'selesai'
        ");
    }
};