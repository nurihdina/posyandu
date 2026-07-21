<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pertumbuhan;
use App\Models\JadwalImunisasi;
use App\Models\Kehamilan;
use App\Models\Anak;

use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index ()
    {
     return view('laporan.index');
    }

    public function penimbangan(Request $request)
    {
        $data = Pertumbuhan::with('anak')
                    ->latest()
                    ->paginate(10);

        return view(
            'laporan.penimbangan',
            compact('data')
        );
    }

    public function penimbanganPdf()
    {
        $data = Pertumbuhan::with('anak')->get();

        $pdf = Pdf::loadView(
            'laporan.pdf.penimbangan',
            compact('data')
        );

        return $pdf->download('laporan_penimbangan.pdf');
    }

    public function imunisasiPdf()
    {
    $data = JadwalImunisasi::with('anak')->get();

    $pdf = Pdf::loadView(
        'laporan.pdf.imunisasi',
        compact('data')
    );

    return $pdf->download('laporan_imunisasi.pdf');
    }

    public function kehamilanPdf()
    {
    $data = Kehamilan::with('user')->get();

    $pdf = Pdf::loadView(
        'laporan.pdf.kehamilan',
        compact('data')
    );

    return $pdf->download('laporan_kehamilan.pdf');
    }

    public function statistikPdf()
    {
    $totalAnak = Anak::count();

    $totalIbuHamil = Kehamilan::count();

    $totalPertumbuhan =
        Pertumbuhan::count();

    $totalImunisasi =
        JadwalImunisasi::count();

    $pdf = Pdf::loadView(
        'laporan.pdf.statistik',
        compact(
            'totalAnak',
            'totalIbuHamil',
            'totalPertumbuhan',
            'totalImunisasi'
        )
    );

    return $pdf->download(
        'laporan_statistik.pdf'
    );
    }
}
