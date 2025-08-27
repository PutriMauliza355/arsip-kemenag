<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;
use App\Models\Dokumen;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil 5 dokumen terbaru
        $dokumens = Dokumen::latest()->take(5)->get();
        $totalDokumen = Dokumen::count(); // Hitung semua dokumen
        $totalDokumenTahunIni = Dokumen::where('tahun', now()->year)->count();
        $totalKategori = Kategori::count();

        // Ambil jumlah dokumen per kategori
        $data = Dokumen::select('kategori_id', DB::raw('COUNT(*) as total'))
            ->groupBy('kategori_id')
            ->with('kategori')
            ->get();

        // Ubah jadi format untuk chart
        $labels = $data->pluck('kategori.nama'); 
        $counts = $data->pluck('total');


        return view('dashboard', compact('dokumens', 'totalDokumen', 'totalKategori', 'totalDokumenTahunIni', 'labels', 'counts'));
    }
}
