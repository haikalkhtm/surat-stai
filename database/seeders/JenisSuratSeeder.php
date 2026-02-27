<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisSurat;

class JenisSuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Surat Keterangan Bebas Pustaka (SKBP)
        JenisSurat::create([
            'nama_surat'            => 'Surat Keterangan Bebas Pustaka',
            'kode_surat'            => 'SKBP',
            'deskripsi'             => 'Surat yang menyatakan bahwa mahasiswa telah bebas dari kewajiban pustaka.',
            'template_file'         => 'template/surat_keterangan_bebas_pustaka.docx',
            'format_nomor'          => '{nomor}/BP/PK/STAI-SUSHA/{bulan}/{tahun}',
            'offset_nomor'          => 0,
            'form_fields'           => null,
            'kalimat_pembuka'       => 'Kepala Perpustakaan Sekolah Tinggi Agama Islam (STAI) Sulthan Syarif Hasyim Siak Sri Indrapura Riau menerangkan bahwa:',
            'pihak_pertama_fields'  => null,
            'kalimat_penghubung'    => null,
            'pihak_kedua_fields'    => json_encode([
                ["label" => "Nama", "sumber" => "mahasiswa", "field" => "name", "bold" => true],
                ["label" => "NIRM", "sumber" => "mahasiswa", "field" => "username", "bold" => false],
                ["label" => "Program Studi", "sumber" => "mahasiswa", "field" => "program_study", "bold" => false],
            ]),
            'paragraf_isi'          => 'Mahasiswa tersebut di atas dinyatakan telah bebas dari pinjaman buku dan tanggungan lainnya pada Perpustakaan STAI Sulthan Syarif Hasyim.',
            'kalimat_penutup'       => 'Demikian surat keterangan ini dibuat dengan sebenarnya, untuk dapat dipergunakan sebagaimana mestinya.',
            'jabatan_penandatangan' => 'Kepala Perpustakaan',
        ]);

        // 2. Surat Keterangan Aktif Kuliah (SKAK)
        JenisSurat::create([
            'nama_surat'            => 'Surat Keterangan Aktif Kuliah',
            'kode_surat'            => 'SKAK',
            'deskripsi'             => 'Surat yang menyatakan bahwa mahasiswa sedang aktif kuliah.',
            'template_file'         => 'template/surat_aktif_mahasiswa.docx',
            'format_nomor'          => '{nomor}/B-K/{prodi}/STAI-SUSHA/{bulan}/{tahun}',
            'offset_nomor'          => 0,
            'form_fields'           => null,
            'kalimat_pembuka'       => 'Yang bertanda tangan dibawah ini Pimpinan Sekolah Tinggi Agama Islam (STAI) Sulthan Syarif Hasyim Siak Sri Indrapura Riau:',
            'pihak_pertama_fields'  => json_encode([
                ["label" => "Nama", "sumber" => "lektor", "field" => "name", "bold" => false],
                ["label" => "NIDN", "sumber" => "lektor", "field" => "username", "bold" => false],
                ["label" => "Jabatan", "sumber" => "statis", "value" => "Ketua STAI-SUSHA Siak Sri Indrapura Riau", "bold" => false]
            ]),
            'kalimat_penghubung'    => 'Dengan ini menerangkan bahwa:',
            'pihak_kedua_fields'    => json_encode([
                ["label" => "Nama", "sumber" => "mahasiswa", "field" => "name", "bold" => true],
                ["label" => "Tempat Tanggal Lahir", "sumber" => "mahasiswa", "field" => "ttl", "bold" => false],
                ["label" => "NIRM", "sumber" => "mahasiswa", "field" => "username", "bold" => false],
                ["label" => "Program Studi", "sumber" => "mahasiswa", "field" => "program_study", "bold" => false],
                ["label" => "Alamat", "sumber" => "mahasiswa", "field" => "alamat", "bold" => false]
            ]),
            'paragraf_isi'          => 'Adalah Benar Mahasiswa Sekolah Tinggi Agama Islam (STAI) Sulthan Syarif Hasyim Siak Sri Indrapura Riau Tahun Akademik [TAHUN]/[TAHUN_DEPAN] dan yang bersangkutan sampai saat ini masih aktif mengikuti perkuliahan.',
            'kalimat_penutup'       => 'Demikian Surat Keterangan ini dibuat dengan sebenarnya, untuk dapat dipergunakan sebagaimana mestinya.',
            'jabatan_penandatangan' => 'Ketua STAI-SUSHA',
        ]);

        // 3. Surat Keterangan Penelitian (SKP)
        JenisSurat::create([
            'nama_surat'            => 'Surat Keterangan Penelitian',
            'kode_surat'            => 'SKP',
            'deskripsi'             => 'Surat yang digunakan untuk melakukan penelitian.',
            'template_file'         => 'template/surat_keterangan_penelitian.docx',
            'format_nomor'          => '{nomor}/B/STAI-SUSHA/{bulan}/{tahun}',
            'offset_nomor'          => 0,
            'form_fields'           => json_encode([
                ["label" => "Judul Penelitian", "name" => "judul_penelitian", "type" => "textarea"],
                ["label" => "Tempat Penelitian", "name" => "tempat_penelitian", "type" => "text"],
                ["label" => "Pembimbing 1", "name" => "pembimbing_1", "type" => "text"],
                ["label" => "Pembimbing 2", "name" => "pembimbing_2", "type" => "text"]
            ]),
            'kalimat_pembuka'       => 'Pimpinan Sekolah Tinggi Agama Islam (STAI) Sulthan Syarif Hasyim Siak Sri Indrapura Riau, dengan ini menerangkan bahwa:',
            'pihak_pertama_fields'  => null,
            'kalimat_penghubung'    => null,
            'pihak_kedua_fields'    => json_encode([
                ["label" => "Nama", "sumber" => "mahasiswa", "field" => "name", "bold" => true],
                ["label" => "NIRM", "sumber" => "mahasiswa", "field" => "username", "bold" => false],
                ["label" => "Program Studi", "sumber" => "mahasiswa", "field" => "program_study", "bold" => false],
                ["label" => "Judul Penelitian", "sumber" => "data_tambahan", "field" => "judul_penelitian", "bold" => true],
                ["label" => "Tempat Penelitian", "sumber" => "data_tambahan", "field" => "tempat_penelitian", "bold" => false],
            ]),
            'paragraf_isi'          => 'Adalah benar mahasiswa kami yang akan melakukan penelitian dalam rangka penyusunan skripsi.',
            'kalimat_penutup'       => 'Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya. Atas bantuan dan kerja samanya kami ucapkan terima kasih.',
            'jabatan_penandatangan' => 'Ketua STAI-SUSHA',
        ]);
    }
}