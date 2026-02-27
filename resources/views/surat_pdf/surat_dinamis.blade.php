<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ $pengajuan->jenisSurat->nama_surat }} - {{ $mahasiswa->name }}</title>
    <style>
        @page { size: A4; margin: 2cm 2.5cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; line-height: 1.3; margin: 0; padding: 0; }
        .container { width: 100%; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px; position: relative; }
        .kop-surat .logo { width: 80px; height: auto; position: absolute; left: 0; top: 5px; }
        .kop-surat h2 { font-size: 16pt; margin: 0; font-weight: bold; }
        .kop-surat h3 { font-size: 14pt; margin: 0; font-weight: bold; }
        .kop-surat h4 { font-size: 12pt; margin: 0; font-weight: bold; }
        .kop-surat p { margin: 2px 0 0 0; font-size: 9pt; font-style: italic; }
        .judul-surat { text-align: center; font-weight: bold; text-decoration: underline; margin-top: 15px; margin-bottom: 5px; font-size: 12pt; text-transform: uppercase; }
        .nomor-surat { text-align: center; margin-top: 0; margin-bottom: 20px; }
        .isi-surat { text-align: justify; }
        .data-table { width: 100%; margin-left: 30px; margin-top: 10px; margin-bottom: 10px; }
        .data-table td { padding: 1px 0; vertical-align: top; }
        .data-table .label { width: 30%; }
        .data-table .separator { width: 3%; text-align: center; }
        .penutup { margin-top: 15px; text-indent: 30px; }
        .tanda-tangan { width: 100%; margin-top: 30px; page-break-inside: avoid; }
        .tanda-tangan .ttd-item { width: 45%; text-align: center; vertical-align: top; }
        .tanda-tangan .ttd-spacer { width: 10%; }
        .tanda-tangan img { height: 100px; width: auto; margin: 5px 0; }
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

        <h4 class="judul-surat">{{ $pengajuan->jenisSurat->nama_surat }}</h4>
        <p class="nomor-surat">No: {{ $pengajuan->nomor_surat }}</p>

        <div class="isi-surat">
            {{-- Kalimat Pembuka --}}
            <p>{{ $pengajuan->jenisSurat->kalimat_pembuka }}</p>

            {{-- Tabel Pihak Pertama --}}
            <table class="data-table">
                @php
                    $pihakPertama = json_decode($pengajuan->jenisSurat->pihak_pertama_fields, true) ?? [];
                @endphp
                @foreach($pihakPertama as $row)
                    @php
                        $nilai = '-';
                        if ($row['sumber'] === 'lektor' && isset($lektor)) {
                            $nilai = $lektor->{$row['field']} ?? '-';
                        } elseif ($row['sumber'] === 'statis') {
                            $nilai = $row['value'] ?? '-';
                        }
                    @endphp
                    <tr>
                        <td class="label">{{ $row['label'] }}</td>
                        <td class="separator">:</td>
                        <td>{!! !empty($row['bold']) && $row['bold'] ? '<strong>'.$nilai.'</strong>' : $nilai !!}</td>
                    </tr>
                @endforeach
            </table>

            {{-- Kalimat Penghubung --}}
            @if($pengajuan->jenisSurat->kalimat_penghubung)
                <p>{{ $pengajuan->jenisSurat->kalimat_penghubung }}</p>
            @endif

            {{-- Tabel Pihak Kedua (Mahasiswa) --}}
            <table class="data-table">
                @php
                    $pihakKedua = json_decode($pengajuan->jenisSurat->pihak_kedua_fields, true) ?? [];
                    $dataTambahan = is_string($pengajuan->data_tambahan) ? json_decode($pengajuan->data_tambahan, true) : ($pengajuan->data_tambahan ?? []);
                @endphp
                @foreach($pihakKedua as $row)
                    @php
                        $nilai = '-';
                        if ($row['sumber'] === 'mahasiswa' && isset($mahasiswa)) {
                            $nilai = $mahasiswa->{$row['field']} ?? '-';
                        } elseif ($row['sumber'] === 'data_tambahan' && is_array($dataTambahan)) {
                            $nilai = $dataTambahan[$row['field']] ?? '-';
                        } elseif ($row['sumber'] === 'statis') {
                            $nilai = $row['value'] ?? '-';
                        }
                    @endphp
                    <tr>
                        <td class="label">{{ $row['label'] }}</td>
                        <td class="separator">:</td>
                        <td>{!! !empty($row['bold']) && $row['bold'] ? '<strong>'.$nilai.'</strong>' : $nilai !!}</td>
                    </tr>
                @endforeach
            </table>

            {{-- Paragraf Isi Dinamis --}}
            @php
                $paragrafIsi = $pengajuan->jenisSurat->paragraf_isi ?? '';
                $paragrafIsi = str_replace('[TAHUN]', date('Y'), $paragrafIsi);
                $paragrafIsi = str_replace('[TAHUN_DEPAN]', date('Y') + 1, $paragrafIsi);
            @endphp
            @if($paragrafIsi)
                <p style="text-align: justify;">{{ $paragrafIsi }}</p>
            @endif

            {{-- Kalimat Penutup --}}
            <p class="penutup">{{ $pengajuan->jenisSurat->kalimat_penutup }}</p>
        </div>

        {{-- TANDA TANGAN (KIRI DINAMIS, KANAN LEKTOR) --}}
        <table class="tanda-tangan">
            <tr>
                {{-- POSISI KIRI (KAPRODI / KEPALA PUSTAKA) --}}
                <td class="ttd-item">
                    {{-- Spasi kosong agar sejajar dengan baris tanggal di sebelah kanan --}}
                    <p>&nbsp;</p> 
                    
                    @if($pengajuan->jenisSurat->kode_surat === 'SKBP')
                        {{-- Logika Jika Surat Bebas Pustaka --}}
                        <p>Kepala Perpustakaan</p>

                        @if(isset($kepalaPustaka) && $kepalaPustaka->tandaTangan && $kepalaPustaka->tandaTangan->file_qr_code)
                            <img src="{{ public_path('storage/' . $kepalaPustaka->tandaTangan->file_qr_code) }}" alt="Tanda Tangan">
                        @else
                            <br><br><br><br>
                        @endif

                        <p style="margin-top: 0;"><strong><u>{{ $kepalaPustaka->name ?? '...........................' }}</u></strong></p>
                        <p style="margin-top: 2px;">NIDN/NIK. {{ $kepalaPustaka->username ?? '...........................' }}</p>
                    
                    @else
                        {{-- Logika Jika Surat Lainnya (Kaprodi) --}}
                        <p>Ketua Program Studi</p>

                        @if(isset($kaprodi) && $kaprodi->tandaTangan && $kaprodi->tandaTangan->file_qr_code)
                            <img src="{{ public_path('storage/' . $kaprodi->tandaTangan->file_qr_code) }}" alt="Tanda Tangan">
                        @else
                            <br><br><br><br>
                        @endif

                        <p style="margin-top: 0;"><strong><u>{{ $kaprodi->name ?? '...........................' }}</u></strong></p>
                        <p style="margin-top: 2px;">NIDN. {{ $kaprodi->username ?? '...........................' }}</p>
                    @endif
                </td>
                
                <td class="ttd-spacer"></td>
                
                {{-- POSISI KANAN (LEKTOR / PIMPINAN) --}}
                <td class="ttd-item">
                    <p>Siak Sri Indrapura, {{ $tanggalSurat }}</p>
                    @if(isset($lektor) && $lektor->tandaTangan && $lektor->tandaTangan->file_qr_code)

                    <p>Ketua STAI-SUSHA</p>

                        <img src="{{ public_path('storage/' . $lektor->tandaTangan->file_qr_code) }}" alt="Tanda Tangan">
                    @else
                        <br><br><br><br>
                    @endif

                    <p style="margin-top: 0;"><strong><u>{{ $lektor->name ?? '...........................' }}</u></strong></p>
                    <p style="margin-top: 2px;">NIDN. {{ $lektor->username ?? '...........................' }}</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>