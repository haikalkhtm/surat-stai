<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Surat Keterangan Bebas Pustaka - {{ $mahasiswa->name }}</title>
    {{-- Style sama dengan surat lainnya --}}
    <style>
    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 12pt;
        line-height: 1.5;
    }

    .container {
        padding: 0 40px;
    }

    .kop-surat {
        text-align: center;
        border-bottom: 4px double #000;
        padding-bottom: 10px;
    }

    .kop-surat .logo {
        width: 90px;
        height: auto;
        position: absolute;
        left: 40px;
        top: 20px;
    }

    .kop-surat h2,
    .kop-surat h3,
    .kop-surat h4 {
        margin: 0;
    }

    .kop-surat p {
        margin: 0;
        font-size: 10pt;
    }

    .judul-surat {
        text-align: center;
        font-weight: bold;
        text-decoration: underline;
        margin-top: 30px;
        margin-bottom: 10px;
    }

    .nomor-surat {
        text-align: center;
        margin-bottom: 30px;
    }

    .isi-surat {
        text-align: justify;
    }

    .data-table {
        width: 100%;
        margin-left: 40px;
        margin-top: 15px;
        margin-bottom: 15px;
        border-collapse: collapse;
    }

    .data-table td {
        padding: 2px 0;
        vertical-align: top;
    }

    .data-table .label {
        width: 35%;
    }

    .data-table .separator {
        width: 5%;
        text-align: center;
    }

    .penutup {
        margin-top: 30px;
    }

    .tanda-tangan {
        width: 100%;
        margin-top: 50px;
    }

    .tanda-tangan .ttd-item {
        width: 45%;
        text-align: center;
    }

    .tanda-tangan .ttd-spacer {
        width: 10%;
    }

    .tanda-tangan img {
        height: 100px;
        width: auto;
        margin-bottom: 5px;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="kop-surat">
            <img src="{{ public_path('img/logo.png') }}" alt="Logo" class="logo">
            <h2>SEKOLAH TINGGI AGAMA ISLAM (STAI)</h2>
            <h3>SULTHAN SYARIF HASYIM</h3>
            <h4>SIAK SRI INDRAPURA RIAU</h4>
            <p>SK BAN-PT Nomor : 1505/SK/BAN-PT/Ak.KP/PT/IX/2022</p>
            <p>Alamat: Jl. Raudhatul Thullab, Kp. Kampung Tengah Kec. Mempura Kab. Siak</p>
        </div>

        <h4 class="judul-surat">SURAT KETERANGAN BEBAS PUSTAKA</h4>
        <p class="nomor-surat">NO. {{ $pengajuan->nomor_surat }}</p>

        <div class="isi-surat">
            <p>Yang bertandatangan di bawah ini, menerangkan bahwa:</p>
            <table class="data-table">
                <tr>
                    <td class="label">Nama</td>
                    <td class="separator">:</td>
                    <td>{{ $mahasiswa->name }}</td>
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
            </table>

            <p>Telah menyelesaikan seluruh administrasi dan tidak mempunyai pinjaman koleksi pustaka pada perpustakaan
                di lingkungan Sekolah Tinggi Agama Islam (STAI) Sulthan Syarif Hasyim Siak Sri Indrapura Riau.</p>

            <p class="penutup">Demikian Surat Keterangan Bebas Pustaka ini dibuat untuk dapat dipergunakan sebagaimana
                mestinya.</p>
        </div>

        <table class="tanda-tangan">
            <tr>
                <td class="ttd-item"></td>
                <td class="ttd-spacer"></td>
                <td class="ttd-item">
                    <p>Siak, {{ $tanggalSurat }}</p>
                    <p>Ka. Perpustakaan</p>
                    {{-- CATATAN: Pastikan Lektor/Pejabat yang ditunjuk memiliki tanda tangan --}}
                    {{-- Jika Ka. Perpustakaan adalah user tersendiri, Anda perlu menyesuaikan logikanya --}}
                    @if($lektor->tandaTangan)
                    <img src="{{ public_path('storage/' . $lektor->tandaTangan->file_qr_code) }}"
                        alt="Tanda Tangan">
                    @else
                    <div style="height: 70px; width: 100%;"></div>
                    @endif
                    <p><strong><u>{{ $lektor->name }}</u></strong></p>
                    <p>NIDN. {{ $lektor->username }}</p>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>