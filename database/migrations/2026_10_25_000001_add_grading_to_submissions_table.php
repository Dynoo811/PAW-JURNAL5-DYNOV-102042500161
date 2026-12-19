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
        Schema::table('submissions', function (Blueprint $table) {
            // TODO 1: Tambahkan kolom nilai (unsignedTinyInteger, nullable)
            // dan catatan_dosen (text, nullable) setelah kolom jawaban.
            $table->unsignedTinyInteger('nilai')->nullable()->after('jawaban');
            $table->text('catatan_dosen')->nullable()->after('nilai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            // TODO 1: Hapus kedua kolom tersebut.
            $table->dropColumn(['nilai', 'catatan_dosen']);
        });
    }
};