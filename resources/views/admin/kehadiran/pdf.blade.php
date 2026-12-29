<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Kehadiran Siswa</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            margin: 20px;
            padding: 0;
            color: #333;
            background-color: #fff;
        }

        /* Tombol Aksi Cetak/Unduh (Hidden saat diprint) */
        .action-bar {
            text-align: right;
            margin-bottom: 20px;
        }

        .btn-download {
            background-color: #dc2626;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .btn-download:hover {
            background-color: #b91c1c;
        }

        /* Header Kop Surat / Judul Laporan */
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 5px 0;
            font-size: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #1e3a8a;
        }

        .header p {
            margin: 0;
            font-size: 13px;
            color: #666;
        }

        /* Information Bar */
        .info-bar {
            margin-bottom: 15px;
            font-size: 12px;
            display: flex;
            justify-content: space-between;
        }

        /* Tabel Data */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        table th, table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
        }

        table th {
            background-color: #f1f5f9;
            color: #1e293b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
        }

        table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .text-center { text-align: center; }

        /* Badge Status */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 10px;
            font-weight: bold;
            border-radius: 4px;
            color: #fff;
        }

        .bg-success { background-color: #16a34a; }
        .bg-danger { background-color: #dc2626; }
        .bg-secondary { background-color: #64748b; }
        .bg-info { background-color: #0284c7; }

        /* Footer Tanda Tangan Cetak */
        .footer-sign {
            margin-top: 40px;
            width: 100%;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }

        .sign-box {
            text-align: center;
            width: 200px;
            font-size: 12px;
        }

        .sign-space {
            height: 60px;
        }

        /* CSS khusus Media Cetak */
        @media print {
            body { margin: 0; }
            .no-print { display: none !important; }
            @page {
                size: A4 landscape;
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body>

    {{-- Tombol Unduh / Cetak Manual --}}
    <div class="action-bar no-print">
        <button onclick="window.print()" class="btn-download">
            🖨️ Simpan sebagai PDF / Cetak Laporan
        </button>
    </div>

    {{-- Header Laporan --}}
    <div class="header">
        <h2>LAPORAN REKAPITULASI KEHADIRAN SISWA</h2>
        <p>Islamic School Center (ISC) — Sistem Informasi Layanan Digital</p>
    </div>

    {{-- Info Cetak --}}
    <div class="info-bar">
        <div><strong>Tanggal Cetak:</strong> {{ date('d F Y - H:i') }} WIB</div>
        <div><strong>Total Record:</strong> {{ count($kehadirans ?? []) }} Data</div>
    </div>

    {{-- Tabel Rekap Kehadiran --}}
    <table>
        <thead>
            <tr>
                <th width="4%" class="text-center">No</th>
                <th width="20%">Nama Siswa</th>
                <th width="10%">Kelas</th>
                <th width="12%">Jurusan</th>
                <th width="22%">Nama Kegiatan</th>
                <th width="10%" class="text-center">Kategori</th>
                <th width="12%" class="text-center">Tanggal</th>
                <th width="10%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kehadirans ?? [] as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>{{ $item->nama_siswa }}</strong></td>
                <td>{{ $item->kelas }}</td>
                <td>{{ $item->jurusan }}</td>
                <td>{{ $item->kegiatan->nama_kegiatan ?? '-' }}</td>
                <td class="text-center">
                    <span class="badge {{ strtolower($item->kegiatan->kategori ?? $item->kegiatan->jenis ?? '') == 'fdi' ? 'bg-success' : 'bg-info' }}">
                        {{ strtoupper($item->kegiatan->kategori ?? $item->kegiatan->jenis ?? '-') }}
                    </span>
                </td>
                <td class="text-center">{{ $item->kegiatan->tanggal ?? '-' }}</td>
                <td class="text-center">
                    @if($item->status == 'hadir')
                        <span class="badge bg-success">Hadir</span>
                    @elseif($item->status == 'tidak_hadir')
                        <span class="badge bg-danger">Tidak Hadir</span>
                    @else
                        <span class="badge bg-secondary">Belum Respon</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding: 20px;">
                    <em>Tidak ada data rekapitulasi kehadiran siswa yang tersedia.</em>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Kolom Tanda Tangan Admin --}}
    <div class="footer-sign">
        <div class="sign-box">
            <p>Cimahi, {{ date('d F Y') }}<br>Administrator System,</p>
            <div class="sign-space"></div>
            <p><strong>({{ auth()->user()->name ?? 'Admin ISC' }})</strong></p>
        </div>
    </div>

</body>
</html>
