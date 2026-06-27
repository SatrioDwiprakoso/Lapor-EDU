<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat {{ $surat->jenis_surat }} - {{ $surat->user->name }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 25px; color: #333; line-height: 1.6; background: #fff; }
        .container { max-width: 750px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 3px solid #145A32; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { margin: 0; color: #0F3D2E; font-size: 22px; font-weight: 700; }
        .header p { margin: 4px 0 0; color: #555; font-size: 14px; }
        .title { text-align: center; margin: 20px 0; font-size: 18px; font-weight: bold; color: #145A32; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table td { padding: 8px 0; vertical-align: top; }
        .info-table td:first-child { width: 160px; font-weight: 600; color: #555; }
        .content-box { background: #f8f9fa; border-left: 4px solid #145A32; padding: 15px; margin: 20px 0; font-style: italic; color: #444; }
        .footer { margin-top: 40px; text-align: right; }
        .signature { display: inline-block; text-align: center; width: 250px; }
        .signature-line { border-top: 2px solid #333; padding-top: 6px; margin-top: 60px; font-weight: 700; }
        .meta { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px dashed #ccc; font-size: 11px; color: #888; }
        .status-badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; color: #fff; background: #27AE60; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Instansi -->
        <div class="header">
            <h1>PEMERINTAH KOTA BOGOR</h1>
            <p>Sistem Pengabdian Masyarakat BuitenZorg</p>
            <p style="font-size: 12px; color: #888; margin-top: 2px;">Jl. Ir. H. Juanda No. 95, Bogor 16113</p>
        </div>

        <!-- Judul Surat -->
        <div class="title">
            SURAT KETERANGAN: {{ strtoupper($surat->jenis_surat) }}
        </div>

        <p style="text-align: center; margin-bottom: 25px; font-weight: 600;">
            Nomor: BZ/{{ str_pad($surat->id, 4, '0', STR_PAD_LEFT) }}/{{ $surat->created_at->format('Ym') }}/SK
        </p>

        <p style="margin-bottom: 10px;">Yang bertanda tangan di bawah ini menerangkan bahwa:</p>

        <!-- Data Warga -->
        <table class="info-table">
            <tr><td>Nama Lengkap</td><td>: {{ $surat->user->name }}</td></tr>
            <tr><td>Email Terdaftar</td><td>: {{ $surat->user->email }}</td></tr>
            <tr><td>Alamat / Lokasi</td><td>: {{ $surat->lokasi ?? '-' }}</td></tr>
            <tr><td>Status Verifikasi</td><td>: <span class="status-badge">{{ ucfirst($surat->status) }}</span></td></tr>
        </table>

        <!-- Keperluan -->
        <p>Dengan ini menerangkan bahwa yang bersangkutan memerlukan surat ini untuk keperluan:</p>
        <div class="content-box">
            {{ $surat->keperluan }}
        </div>

        <p style="margin-top: 20px;">Demikian surat ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

        <!-- Tanda Tangan Digital -->
        <div class="footer">
            <p>Bogor, {{ $surat->created_at->format('d F Y') }}</p>
            <div class="signature">
                <p style="margin-bottom: 40px;"><strong>Admin BuitenZorg</strong><br><em style="font-size: 12px; color: #666;">Sistem Terverifikasi</em></p>
                <div class="signature-line">( Digital Signature )</div>
            </div>
        </div>

        <!-- Footer Meta -->
        <div class="meta">
            <p><strong>ID Verifikasi:</strong> #{{ str_pad($surat->id, 4, '0', STR_PAD_LEFT) }} | 
            Tanggal Cetak: {{ date('d F Y H:i') }} WIB</p>
            <p><em>Surat ini diterbitkan secara otomatis oleh Sistem BuitenZorg & tidak memerlukan tanda tangan basah.</em></p>
        </div>
    </div>
</body>
</html>