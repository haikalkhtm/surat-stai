<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Surat Keterangan Aktif Kuliah - {{ $mahasiswa->name }}</title>
    <style>
    /* Mengatur Ukuran Kertas A4 dan Margin Halaman */
    @page {
        size: A4;
        margin: 2cm 2.5cm;
        /* Atas/Bawah 2cm, Kiri/Kanan 2.5cm */
    }

    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 11pt;
        /* Sedikit diperkecil dari 12pt agar aman */
        line-height: 1.3;
        /* Jarak antar baris diperpadat (standar surat resmi 1.15 - 1.5) */
        margin: 0;
        padding: 0;
    }

    /* Container tidak perlu padding besar jika @page sudah diatur */
    .container {
        width: 100%;
    }

    .kop-surat {
        text-align: center;
        border-bottom: 3px double #000;
        /* Sedikit ditipiskan */
        padding-bottom: 8px;
        margin-bottom: 20px;
        position: relative;
        /* Penting untuk posisi logo absolute */
    }

    .kop-surat .logo {
        width: 80px;
        /* Diperkecil sedikit */
        height: auto;
        position: absolute;
        left: 0;
        /* Disesuaikan dengan margin halaman */
        top: 5px;
    }

    .kop-surat h2 {
        font-size: 16pt;
        margin: 0;
        font-weight: bold;
    }

    .kop-surat h3 {
        font-size: 14pt;
        margin: 0;
        font-weight: bold;
    }

    .kop-surat h4 {
        font-size: 12pt;
        margin: 0;
        font-weight: bold;
    }

    .kop-surat p {
        margin: 2px 0 0 0;
        font-size: 9pt;
        font-style: italic;
    }

    .judul-surat {
        text-align: center;
        font-weight: bold;
        text-decoration: underline;
        margin-top: 15px;
        /* Jarak dikurangi */
        margin-bottom: 5px;
        font-size: 12pt;
    }

    .nomor-surat {
        text-align: center;
        margin-top: 0;
        margin-bottom: 20px;
        /* Jarak ke isi surat */
    }

    .isi-surat {
        text-align: justify;
    }

    /* Tabel Data */
    .data-table {
        width: 100%;
        margin-left: 30px;
        /* Indentasi dikurangi sedikit */
        margin-top: 10px;
        margin-bottom: 10px;
    }

    .data-table td {
        padding: 1px 0;
        /* Padding baris tabel diperkecil */
        vertical-align: top;
    }

    .data-table .label {
        width: 30%;
    }

    .data-table .separator {
        width: 3%;
        text-align: center;
    }

    .penutup {
        margin-top: 15px;
        text-indent: 30px;
        /* Menjorok ke dalam sedikit seperti paragraf */
    }

    /* Tanda Tangan */
    .tanda-tangan {
        width: 100%;
        margin-top: 30px;
        /* Jarak dari penutup ke TTD */
        page-break-inside: avoid;
        /* Mencegah TTD pindah ke halaman 2 sendirian */
    }

    .tanda-tangan .ttd-item {
        width: 45%;
        text-align: center;
        vertical-align: top;
    }

    .tanda-tangan .ttd-spacer {
        width: 10%;
    }

    .tanda-tangan img {
        height: 100px;
        /* Ukuran TTD disesuaikan */
        width: auto;
        margin: 5px 0;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="kop-surat">
            {{-- Logo disesuaikan posisinya --}}
            <img src="{{ public_path('img/logo.png') }}" alt="Logo" class="logo">

            <h2>SEKOLAH TINGGI AGAMA ISLAM (STAI)</h2>
            <h3>SULTHAN SYARIF HASYIM</h3>
            <h4>SIAK SRI INDRAPURA RIAU</h4>
            <p>SK BAN-PT Nomor : 1505/SK/BAN-PT/Ak.KP/PT/IX/2022</p>
            <p>Alamat: Jl. Raudhatul Thullab, Kp. Kampung Tengah Kec. Mempura Kab. Siak</p>
        </div>

        <h4 class="judul-surat">SURAT KETERANGAN AKTIF KULIAH</h4>
        <p class="nomor-surat">No: {{ $pengajuan->nomor_surat }}</p>

        <div class="isi-surat">
            <p>Yang bertanda tangan dibawah ini Pimpinan Sekolah Tinggi Agama Islam (STAI) Sulthan Syarif Hasyim Siak
                Sri Indrapura Riau:</p>

            <table class="data-table">
                <tr>
                    <td class="label">Nama</td>
                    <td class="separator">:</td>
                    <td>{{ $lektor->name }}</td>
                </tr>
                <tr>
                    <td class="label">NIDN</td>
                    <td class="separator">:</td>
                    <td>{{ $lektor->username }}</td>
                </tr>
                <tr>
                    <td class="label">Jabatan</td>
                    <td class="separator">:</td>
                    <td>Ketua STAI-SUSHA Siak Sri Indrapura Riau</td>
                </tr>
            </table>

            <p>Dengan ini menerangkan bahwa:</p>

            <table class="data-table">
                <tr>
                    <td class="label">Nama</td>
                    <td class="separator">:</td>
                    <td><strong>{{ $mahasiswa->name }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Tempat Tanggal Lahir</td>
                    <td class="separator">:</td>
                    <td>{{ $mahasiswa->ttl }}</td>
                </tr>
                <tr>
                    <td class="label">NIRM</td>
                    <td class="separator">:</td>
                    <td>{{ $mahasiswa->username }}</td>
                </tr>
                <tr>
                    <td class="label">Program Studi</td>
                    <td class="separator">:</td>
                    <td>{{ $mahasiswa->program_study }}</td>
                </tr>
                <tr>
                    <td class="label">Alamat</td>
                    <td class="separator">:</td>
                    <td>{{ $mahasiswa->alamat }}</td>
                </tr>
            </table>

            <p style="text-align: justify;">Adalah Benar Mahasiswa Sekolah Tinggi Agama Islam (STAI) Sulthan Syarif
                Hasyim Siak Sri Indrapura Riau Tahun Akademik {{ date('Y') }}/{{ date('Y')+1 }} dan yang bersangkutan
                sampai saat ini masih aktif mengikuti perkuliahan.</p>

            <p class="penutup">Demikian Surat Keterangan ini dibuat dengan sebenarnya, untuk dapat dipergunakan
                sebagaimana mestinya.</p>
        </div>

        <table class="tanda-tangan">
            <tr>
                <td class="ttd-item">
                </td>
                <td class="ttd-spacer"></td>
                <td class="ttd-item">
                    <p>Siak Sri Indrapura, {{ $tanggalSurat }}</p>
                    <p>Ketua STAI-SUSHA</p>

                    <img src="{{ public_path('storage/' . $lektor->tandaTangan->file_qr_code) }}"
                        alt="Tanda Tangan">

                    <p style="margin-top: 0;"><strong><u>{{ $lektor->name }}</u></strong></p>
                    <p style="margin-top: 2px;">NIDN. {{ $lektor->username }}</p>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>