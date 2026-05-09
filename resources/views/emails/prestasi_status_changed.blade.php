<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4F46E5; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .status { 
            padding: 10px 20px; 
            border-radius: 5px; 
            display: inline-block;
            font-weight: bold;
            margin: 10px 0;
        }
        .status-disetujui { background: #10B981; color: white; }
        .status-ditolak { background: #EF4444; color: white; }
        .status-revisi { background: #F59E0B; color: white; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { 
            display: inline-block; 
            padding: 12px 24px; 
            background: #4F46E5; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Sistem Prestasi Mahasiswa</h1>
        </div>

        <!-- Content -->
        <div class="content">
            <p>Halo <strong>{{ $prestasi->mahasiswa->user->name }}</strong>,</p>
            
            <p>Berikut adalah update status pengajuan prestasi Anda:</p>
            
            <div class="status status-{{ $prestasi->status }}">
                {{ $statusText }}
            </div>

            <h3>Detail Prestasi:</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0;"><strong>Nama Kompetisi:</strong></td>
                    <td style="padding: 8px 0;">{{ $prestasi->nama_kompetisi }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Penyelenggara:</strong></td>
                    <td style="padding: 8px 0;">{{ $prestasi->penyelenggara }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Kategori:</strong></td>
                    <td style="padding: 8px 0;">{{ $prestasi->kategori->nama_kategori }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Tingkat:</strong></td>
                    <td style="padding: 8px 0;">{{ $prestasi->tingkat->nama_tingkat }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Tanggal:</strong></td>
                    <td style="padding: 8px 0;">{{ $prestasi->tanggal_pelaksanaan->format('d F Y') }}</td>
                </tr>
            </table>

            @if($prestasi->status === 'ditolak' || $prestasi->status === 'revisi')
                @if($prestasi->catatan_admin)
                    <div style="background: #FEF2F2; border-left: 4px solid #EF4444; padding: 15px; margin: 20px 0;">
                        <strong>Catatan dari Admin:</strong>
                        <p style="margin: 10px 0 0 0;">{{ $prestasi->catatan_admin }}</p>
                    </div>
                @endif
            @endif

            <p>Silakan login ke sistem untuk melihat detail lebih lanjut:</p>
            
            <a href="{{ url('/prestasi/' . $prestasi->id) }}" class="button">
                Lihat Detail Prestasi
            </a>

            <p style="margin-top: 30px; font-size: 14px; color: #666;">
                Jika Anda memiliki pertanyaan, silakan hubungi administrator.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; {{ date('Y') }} Sistem Prestasi Mahasiswa. All rights reserved.</p>
        </div>
    </div>
</body>
</html>