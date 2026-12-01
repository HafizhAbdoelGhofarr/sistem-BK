<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digiself_configs', function (Blueprint $table) {
            $table->id();
            $table->string('modul', 50)->unique();
            $table->longText('payload');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('digiself_refleksi', function (Blueprint $table) {
            $table->longText('jawaban_json')->nullable()->after('catatan_refleksi');
        });

        Schema::table('digiself_rencana_aksi', function (Blueprint $table) {
            $table->longText('jawaban_json')->nullable()->after('status');
        });

        Schema::table('digiself_jurnal_evaluasi', function (Blueprint $table) {
            $table->longText('jawaban_json')->nullable()->after('langkah_perbaikan');
        });
    }

    public function down(): void
    {
        Schema::table('digiself_jurnal_evaluasi', function (Blueprint $table) {
            $table->dropColumn('jawaban_json');
        });

        Schema::table('digiself_rencana_aksi', function (Blueprint $table) {
            $table->dropColumn('jawaban_json');
        });

        Schema::table('digiself_refleksi', function (Blueprint $table) {
            $table->dropColumn('jawaban_json');
        });

        Schema::dropIfExists('digiself_configs');
    }
};
