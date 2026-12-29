<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KehadiranSiswa;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        $query = KehadiranSiswa::with('kegiatan');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kehadirans = $query->latest()->get();

        if ($request->filled('kategori')) {
            $kategoriFilter = strtolower($request->kategori);
            $kehadirans = $kehadirans->filter(function ($item) use ($kategoriFilter) {
                if (!$item->kegiatan) {
                    return false;
                }
                $kegiatanKategori = strtolower(
                    $item->kegiatan->kategori ??
                    $item->kegiatan->jenis ??
                    ''
                );
                return $kegiatanKategori === $kategoriFilter;
            });
        }

        // Fitur Ekspor ke CSV
        if ($request->has('export') && $request->export == 'csv') {
            $filename = "rekap-kehadiran-" . date('Y-m-d') . ".csv";

            $callback = function() use ($kehadirans) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                fputcsv($file, ['No', 'Nama Siswa', 'Kelas', 'Jurusan', 'Nama Kegiatan', 'Kategori', 'Tanggal', 'Status'], ';');

                $no = 1;
                foreach ($kehadirans as $item) {
                    fputcsv($file, [
                        $no++,
                        $item->nama_siswa,
                        $item->kelas,
                        $item->jurusan,
                        $item->kegiatan->nama_kegiatan ?? '-',
                        strtoupper($item->kegiatan->kategori ?? $item->kegiatan->jenis ?? '-'),
                        $item->kegiatan->tanggal ?? '-',
                        ucfirst(str_replace('_', ' ', $item->status))
                    ], ';');
                }
                fclose($file);
            };

            return new StreamedResponse($callback, 200, [
                "Content-Type" => "text/csv; charset=UTF-8",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ]);
        }

        // Fitur Ekspor / Cetak ke PDF (menggunakan view khusus cetak)
        if ($request->has('export') && $request->export == 'pdf') {
            return view('admin.kehadiran.pdf', compact('kehadirans'));
        }

        return view('admin.kehadiran.index', compact('kehadirans'));
    }
}
