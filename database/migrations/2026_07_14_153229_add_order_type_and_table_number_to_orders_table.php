<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('tipe_pesanan', ['dine_in', 'take_away'])
                ->default('dine_in')
                ->after('user_id');

            $table->unsignedInteger('nomor_meja')
                ->nullable()
                ->after('tipe_pesanan');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'tipe_pesanan',
                'nomor_meja',
            ]);
        });
    }
};