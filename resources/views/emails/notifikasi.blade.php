<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi Surat</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    
    <h3>Halo, {{ $data['nama'] }}</h3>

    <p>Berikut adalah informasi terbaru mengenai pengajuan surat Anda:</p>

    <div style="background: #f4f4f4; padding: 15px; border-radius: 5px; margin: 20px 0;">
        <p><strong>Jenis Surat:</strong> {{ $data['jenis_surat'] }}</p>
        <p><strong>Status Terbaru:</strong> <span style="color: blue; font-weight: bold;">{{ $data['status'] }}</span></p>
        
        @if(isset($data['pesan_tambahan']))
            <p><strong>Catatan:</strong> {{ $data['pesan_tambahan'] }}</p>
        @endif
    </div>

    @if(isset($data['link_download']))
        <p>Surat Anda telah selesai. Silakan unduh melalui tombol di bawah ini:</p>
        <a href="{{ $data['link_download'] }}" style="background-color: #198754; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">Download Surat</a>
    @else
        <p>Silakan pantau terus status pengajuan Anda melalui website.</p>
    @endif

    <br>
    <p>Terima kasih,<br>
    <strong>Sistem Akademik STAI Sulthan Syarif Hasyim</strong></p>

</body>
</html>