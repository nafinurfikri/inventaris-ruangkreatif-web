<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $kondisiCounts = [
            'Baik' => Barang::where('kondisi', 'Baik')->count(),
            'Rusak Ringan' => Barang::where('kondisi', 'Rusak Ringan')->count(),
            'Rusak Berat' => Barang::where('kondisi', 'Rusak Berat')->count(),
        ];
        $kategoriCounts = Kategori::withCount('barangs')
        ->whereHas('barangs')
        ->orderByDesc('barangs_count')
        ->get();

        return view('dashboard', compact('totalBarang', 'kondisiCounts', 'kategoriCounts'));
    }
}
