<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Surat Keterangan Penelitian - {{ $mahasiswa->name }}</title>
    <style>
    /* Pengaturan Halaman A4 yang Lebih Efisien */
    @page {
        size: A4;
        /* Margin diperkecil agar muat 1 halaman */
        margin: 2.5cm 3cm;
    }

    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 1rem;
        /* Font diperkecil sedikit */
        line-height: 1.15;
        /* Spasi baris lebih rapat */
        color: #000;
    }

    /* Kop Surat */
    .kop-surat {
        text-align: center;
        border-bottom: 3px double #000;
        padding-bottom: 5px;
        margin-bottom: 15px;
        /* Jarak ke judul dikurangi */
        position: relative;
    }

    .kop-surat .logo {
        width: 75px;
        /* Logo diperkecil sedikit */
        height: auto;
        position: absolute;
        left: 0;
        top: 0;
    }

    .kop-surat h2 {
        font-size: 14pt;
        margin: 0;
        font-weight: bold;
        text-transform: uppercase;
    }

    .kop-surat h3 {
        font-size: 12pt;
        margin: 0;
        font-weight: bold;
        text-transform: uppercase;
    }

    .kop-surat p {
        margin: 0;
        font-size: 9pt;
    }

    .kop-surat .alamat {
        font-style: italic;
    }

    /* Judul Surat */
    .judul-surat {
        text-align: center;
        font-weight: bold;
        text-decoration: underline;
        font-size: 12pt;
        margin-bottom: 2px;
    }

    .nomor-surat {
        text-align: center;
        margin-top: 0;
        margin-bottom: 15px;
        /* Jarak ke isi dikurangi */
        font-size: 11pt;
    }

    /* Isi Surat */
    .isi-surat {
        text-align: justify;
    }

    .isi-surat p {
        margin-bottom: 5px;
        /* Jarak antar paragraf */
    }

    /* Tabel Data */
    .data-table {
        width: 100%;
        /* margin-left: 20px; */
        margin-top: 20px;
        margin-bottom: 5px;
        border-collapse: collapse;
    }

    .data-table td {
        padding: 1px 0;
        /* Padding baris sangat tipis */
        vertical-align: top;
    }

    .label-col {
        width: 160px;
    }

    .sep-col {
        width: 15px;
        text-align: center;
    }

    /* Penutup */
    .penutup {
        margin-top: 20px;
        /* text-indent: 40px; */
    }

    /* Tanda Tangan */
    .tanda-tangan {
        width: 100%;
        margin-top: 25px;
        /* Jarak dari penutup ke TTD dikurangi */
        page-break-inside: avoid;
    }

    .ttd-container {
        float: right;
        /* width: 15%; */
        text-align: left;
    }

    .ttd-img {
        height: 100px;
        /* Tanda tangan diperkecil sedikit */
        width: auto;
        display: block;
        margin: 2px 0;
    }

    /* Utilitas */
    .bold {
        font-weight: bold;
    }

    .uppercase {
        text-transform: uppercase;
    }

    .clear {
        clear: both;
    }
    </style>
</head>

<body>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <img src="{{ public_path('img/logo.png') }}" alt="Logo" class="logo">

        <h2>SEKOLAH TINGGI AGAMA ISLAM (STAI)</h2>
        <h2>SULTHAN SYARIF HASYIM</h2>
        <h3>SIAK SRI INDRAPURA RIAU</h3>
        <p class="bold">TERAKREDITASI SK BAN-PT Nomor : 1505/SK/BAN-PT/Ak.KP/PT/IX/2022</p>
        <p class="alamat">Alamat: Jl. Raudhatul Thullab, Kp. Kampung Tengah Kec. Mempura Kab. Siak</p>
    </div>

    <!-- JUDUL -->
    <div class="judul-surat">SURAT KETERANGAN PENELITIAN</div>
    <div class="nomor-surat">No : {{ $pengajuan->nomor_surat }}</div>

    <div class="isi-surat">
        <p>Yang bertanda tangan dibawah ini Pimpinan Sekolah Tinggi Agama Islam (STAI) Sulthan Syarif Hasyim Siak Sri
            Indrapura Riau:</p>

        <!-- DATA PIMPINAN -->
        <table class="data-table">
            <tr>
                <td class="label-col">Nama</td>
                <td class="sep-col">:</td>
                <td class="bold">{{ $lektor->name }}</td>
            </tr>
            <tr>
                <td class="label-col">NIDN</td>
                <td class="sep-col">:</td>
                <td>{{ $lektor->username }}</td>
            </tr>
            <tr>
                <td class="label-col">Jabatan</td>
                <td class="sep-col">:</td>
                <td>Ketua STAI Sulthan Syarif Hasyim Siak Sri Indrapura Riau</td>
            </tr>
        </table>

        <p>Dengan ini menerangkan bahwa :</p>

        <!-- DATA MAHASISWA -->
        <table class="data-table">
            <tr>
                <td class="label-col">Nama</td>
                <td class="sep-col">:</td>
                <td class="bold uppercase">{{ $mahasiswa->name }}</td>
            </tr>
            <tr>
                <td class="label-col">NIRM</td>
                <td class="sep-col">:</td>
                <td>{{ $mahasiswa->username }}</td>
            </tr>
            <tr>
                <td class="label-col">Program Studi</td>
                <td class="sep-col">:</td>
                <td>{{ $mahasiswa->program_study }}</td>
            </tr>
            <tr>
                <td class="label-col">Judul Penelitian</td>
                <td class="sep-col">:</td>
                <td>{{ $pengajuan->data_tambahan['judul_penelitian'] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-col">Tempat Penelitian</td>
                <td class="sep-col">:</td>
                <td>{{ $pengajuan->data_tambahan['tempat_penelitian'] ?? '-' }}</td>
            </tr>
            {{-- Data Pembimbing --}}
            <tr>
                <td class="label-col">Pembimbing I</td>
                <td class="sep-col">:</td>
                <td>{{ $pengajuan->data_tambahan['pembimbing_1'] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-col">Pembimbing II</td>
                <td class="sep-col">:</td>
                <td>{{ $pengajuan->data_tambahan['pembimbing_2'] ?? '-' }}</td>
            </tr>
        </table>

        <p class="penutup" style="text-align: justify;">
            Yang bersangkutan telah melakukan penelitian di Sekolah Tinggi Agama Islam (STAI) Sulthan Syarif Hasyim Siak
            Sri Indrapura Riau dalam rangka menyelesaikan penelitian skripsi Sekolah Tinggi Agama Islam (STAI) Sulthan
            Syarif Hasyim Siak Sri Indrapura Riau Tahun Akademik {{ date('Y') }}/{{ date('Y')+1 }}.
        </p>

        <p class="penutup">
            Demikian Surat Keterangan ini dibuat dengan sebenarnya, untuk dapat dipergunakan sebagaimana mestinya.
        </p>
    </div>

    <!-- TANDA TANGAN -->
    <div class="tanda-tangan">
        <div class="ttd-container">
            <p>Siak Sri Indrapura, {{ $tanggalSurat }}</p>
            <p>Ketua STAI-SUSHA</p>

            @if($lektor->tandaTangan)
            <img src="{{ public_path('storage/' . $lektor->tandaTangan->file_qr_code) }}" alt="Tanda Tangan"
                class="ttd-img">
            @else
            <br><br><br> <!-- Space kosong jika TTD belum ada -->
            @endif

            <p style="text-decoration: underline; font-weight: bold; margin-bottom: 0;">{{ $lektor->name }}</p>
            <p style="margin-top: 0;">NIDN. {{ $lektor->username }}</p>
        </div>
        <div class="clear"></div>
    </div>

</body>

</html>