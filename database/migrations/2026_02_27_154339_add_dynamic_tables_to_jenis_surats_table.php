<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jenis_surats', function (Blueprint $table) {
            // 1. Kebutuhan Form & Penomoran Dinamis
            $table->json('form_fields')->nullable()->after('template_file')
                  ->comment('Struktur input form tambahan untuk mahasiswa');
            $table->string('format_nomor')->nullable()->after('form_fields')
                  ->comment('Format string penomoran surat');
            $table->integer('offset_nomor')->default(0)->after('format_nomor')
                  ->comment('Angka mulai untuk nomor urut surat');

            // 2. Kebutuhan Isi Surat Dinamis
            $table->text('kalimat_pembuka')->nullable()->after('offset_nomor');
            $table->json('pihak_pertama_fields')->nullable()->after('kalimat_pembuka');
            $table->text('kalimat_penghubung')->nullable()->after('pihak_pertama_fields');
            $table->json('pihak_kedua_fields')->nullable()->after('kalimat_penghubung');
            $table->text('paragraf_isi')->nullable()->after('pihak_kedua_fields');
            $table->text('kalimat_penutup')->nullable()->after('paragraf_isi');
            $table->string('jabatan_penandatangan')->nullable()->after('kalimat_penutup');
        });
    }

    public function down(): void
    {
        Schema::table('jenis_surats', function (Blueprint $table) {
            $table->dropColumn([
                'form_fields',
                'format_nomor',
                'offset_nomor',
                'kalimat_pembuka',
                'pihak_pertama_fields',
                'kalimat_penghubung',
                'pihak_kedua_fields',
                'paragraf_isi',
                'kalimat_penutup',
                'jabatan_penandatangan'
            ]);
        });
    }
};