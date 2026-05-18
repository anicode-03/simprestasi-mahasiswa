<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Surat Keterangan Prestasi</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm 20mm 25mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #000;
            background: #fff;
            line-height: 1.5;
        }

        /* ===== KOP SURAT ===== */
        /* Gunakan <table> murni agar DOMPDF render benar */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .kop-table td.col-logo {
            width: 75pt;
            text-align: center;
            vertical-align: middle;
            padding-bottom: 8pt;
        }

        .kop-table td.col-logo img {
            width: 65pt;
            height: 65pt;
        }

        .kop-table td.col-logo .logo-box {
            width: 65pt;
            height: 65pt;
            border: 2pt solid #000;
            font-size: 8pt;
            font-weight: bold;
            text-align: center;
            line-height: 65pt;
        }

        .kop-table td.col-text {
            text-align: center;
            vertical-align: middle;
            padding-bottom: 8pt;
        }

        .kop-table td.col-spacer {
            width: 75pt; /* menyeimbangkan sisi kanan agar teks benar-benar terpusat */
        }

        .instansi-kementerian {
            font-size: 10pt;
            font-weight: normal;
            text-transform: uppercase;
            letter-spacing: 0.3pt;
        }

        .instansi-nama {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .instansi-alamat {
            font-size: 8pt;
            line-height: 1.4;
        }

        .garis-kop {
            border: none;
            border-top: 3pt solid #000;
            margin: 0 0 12pt 0;
        }

        /* ===== JUDUL ===== */
        .judul-wrap {
            text-align: center;
            margin-bottom: 12pt;
        }

        .judul-wrap h2 {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 1pt;
        }

        .judul-wrap .nomor {
            font-size: 10.5pt;
            margin-top: 2pt;
        }

        /* ===== ISI ===== */
        .isi {
            margin-bottom: 4pt;
        }

        .isi p {
            margin-bottom: 6pt;
        }

        /* ===== DATA TABLE ===== */
        /* table-layout:fixed + width dikunci = kolom tidak meluber di DOMPDF */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin: 4pt 0 10pt 20pt;
            /* indent kiri */
        }

        /* Karena margin-left tidak selalu dihormati DOMPDF pada table,
           kita pakai wrapper td dengan padding */
        .data-table td {
            vertical-align: top;
            font-size: 11pt;
            padding: 1.5pt 3pt;
            overflow: hidden;
        }

        .data-table td.col-key   { width: 32%; }
        .data-table td.col-sep   { width: 4%;  text-align: center; }
        .data-table td.col-val   { width: 64%; }

        /* ===== PENUTUP ===== */
        .penutup {
            margin-top: 6pt;
        }

        .penutup p {
            text-align: justify;
            margin-bottom: 8pt;
            font-size: 11pt;
            line-height: 1.6;
        }

        /* ===== TANDA TANGAN ===== */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 20pt;
        }

        .ttd-table td {
            width: 50%;
            vertical-align: top;
        }

        .ttd-kanan {
            text-align: center;
        }

        .ttd-kanan p {
            margin-bottom: 3pt;
        }

        .ttd-kanan .jabatan {
            font-weight: bold;
            margin-bottom: 55pt;
        }

        .ttd-kanan .nama-ttd {
            font-weight: bold;
            text-decoration: underline;
        }

        .ttd-kanan .nip-ttd {
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="page">

    {{-- ===== KOP SURAT ===== --}}
    <table class="kop-table">
        <tr>
            <td class="col-logo">
                @if (file_exists(public_path('assets/img/logo.png')))
                    <img src="{{ public_path('assets/img/logo.png') }}" alt="Logo Polije">
                @else
                    <div class="logo-box">LOGO</div>
                @endif
            </td>
            <td class="col-text">
                <p class="instansi-kementerian">Kementerian Pendidikan, Kebudayaan, Riset dan Teknologi</p>
                <p class="instansi-nama">Politeknik Negeri Jember</p>
                <p class="instansi-alamat">
                    Jalan Mastrip Kotak Pos 164 Jember Telp. 333532, 333533, 333534 Fax. (0331) 333531<br>
                    E-mail : Polije@polije.ac.id &nbsp;&nbsp; Web Site : http://www.polije.ac.id
                </p>
            </td>
            <td class="col-spacer"></td>
        </tr>
    </table>
    <hr class="garis-kop">

    {{-- ===== JUDUL SURAT ===== --}}
    <div class="judul-wrap">
        <h2>Surat Keterangan</h2>
        <p class="nomor">Nomor : {{ $surat->nomor_surat }}</p>
    </div>

    {{-- ===== PEMBUKA ===== --}}
    <div class="isi">
        <p>Yang bertanda tangan dibawah ini :</p>
    </div>

    <table class="data-table">
        <tr>
            <td class="col-key">Nama</td>
            <td class="col-sep">:</td>
            <td class="col-val">Saiful Bukhori, S.T., M.Kom</td>
        </tr>
        <tr>
            <td class="col-key">NIP</td>
            <td class="col-sep">:</td>
            <td class="col-val">19780315 200501 1 002</td>
        </tr>
        <tr>
            <td class="col-key">Pangkat / Gol / Ruang</td>
            <td class="col-sep">:</td>
            <td class="col-val">Penata Tk.I / IIId</td>
        </tr>
        <tr>
            <td class="col-key">Jabatan</td>
            <td class="col-sep">:</td>
            <td class="col-val">Wakil Direktur Bidang Kemahasiswaan</td>
        </tr>
        <tr>
            <td class="col-key">Pada</td>
            <td class="col-sep">:</td>
            <td class="col-val">Politeknik Negeri Jember</td>
        </tr>
    </table>

    <div class="isi">
        <p>Menerangkan bahwa mahasiswa yang namanya dibawah ini :</p>
    </div>

    <table class="data-table">
        <tr>
            <td class="col-key">Nama</td>
            <td class="col-sep">:</td>
            <td class="col-val"><strong>{{ $surat->mahasiswa->user->name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="col-key">NIM / Semester</td>
            <td class="col-sep">:</td>
            <td class="col-val">
                {{ $surat->mahasiswa->nim ?? '-' }}
                @php
                    $angkatan = $surat->mahasiswa->angkatan ?? null;
                    $semester = $angkatan ? ((int) date('Y') - (int) $angkatan) * 2 + 1 : '-';
                @endphp
                / {{ $semester }}
            </td>
        </tr>
        <tr>
            <td class="col-key">Jurusan</td>
            <td class="col-sep">:</td>
            <td class="col-val">{{ $surat->mahasiswa->jurusan ?? '-' }}</td>
        </tr>
        <tr>
            <td class="col-key">Program Studi</td>
            <td class="col-sep">:</td>
            <td class="col-val">{{ $surat->mahasiswa->prodi ?? '-' }}</td>
        </tr>
    </table>

    {{-- ===== ISI POKOK & PENUTUP ===== --}}
    <div class="penutup">
        <p>
            Adalah benar-benar Mahasiswa Politeknik Negeri Jember yang telah meraih prestasi dalam kegiatan
            <strong>{{ $surat->prestasi->nama_kompetisi ?? '-' }}</strong>
            yang diselenggarakan oleh <strong>{{ $surat->prestasi->penyelenggara ?? '-' }}</strong>
            di {{ $surat->prestasi->lokasi ?? '-' }},
            pada tanggal
            @if ($surat->prestasi->tanggal_pelaksanaan)
                {{ \Carbon\Carbon::parse($surat->prestasi->tanggal_pelaksanaan)->translatedFormat('d F Y') }}
            @else
                -
            @endif
            dengan capaian
            <strong>{{ $surat->prestasi->capaian->nama_capaian ?? '-' }}</strong>
            tingkat <strong>{{ $surat->prestasi->tingkat->nama_tingkat ?? '-' }}</strong>.
        </p>

        <p>
            Surat Keterangan ini diberikan untuk digunakan sebagaimana mestinya sebagai
            {{ $surat->keperluan ?? 'keperluan yang bersangkutan' }}.
        </p>

        <p>
            Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.
        </p>
    </div>

    {{-- ===== TANDA TANGAN ===== --}}
    <table class="ttd-table">
        <tr>
            <td>
                {{-- Kiri kosong / QR Code --}}
            </td>
            <td>
                <div class="ttd-kanan">
                    <p class="kota-tanggal">Jember, {{ \Carbon\Carbon::parse($surat->tanggal_cetak)->translatedFormat('d F Y') }}</p>
                    <p class="jabatan">Wakil Direktur Bidang Kemahasiswaan,</p>
                    <p class="nama-ttd">Saiful Bukhori, S.T., M.Kom</p>
                    <p class="nip-ttd">NIP. 19780315 200501 1 002</p>
                </div>
            </td>
        </tr>
    </table>

</div>
</body>
</html>