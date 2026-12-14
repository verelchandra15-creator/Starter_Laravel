<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        // Ganti dengan query database proyek Anda
        $totalProyek = 0;
        $rataRataProgres = 0;
        $jumlahRencana = 0;
        $jumlahBerjalan = 0;
        $rencanaBerjalan = $jumlahRencana + $jumlahBerjalan;
        $selesai = 0;
        $terlambat = 0;
        $totalNilai = 0;

        $statusDistribution = [
            'Rencana' => $jumlahRencana,
            'Berjalan' => $jumlahBerjalan,
            'Selesai' => $selesai,
            'Terlambat' => $terlambat,
        ];

        return view('projects.index', compact(
            'totalProyek',
            'rataRataProgres',
            'rencanaBerjalan',
            'jumlahRencana',
            'jumlahBerjalan',
            'selesai',
            'terlambat',
            'totalNilai',
            'statusDistribution'
        ));
    }

    public function store(Request $request)
    {
        // Tambahkan logika simpan proyek baru di sini
        return redirect()->route('projects.index')->with('success', 'Proyek berhasil ditambahkan.');
    }
}
