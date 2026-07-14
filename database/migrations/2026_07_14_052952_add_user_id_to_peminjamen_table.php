<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            $table->foreignId('user_id')
            ->after('alat_id')
            ->constrained()
            ->cascadeOnDelete();
            $table->dropColumn('nama_peminjam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            $table->string('nama_peminjam')->after('alat_id');
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
