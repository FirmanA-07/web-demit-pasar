<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komoditas;
use App\Models\CatatanPangan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PanganController extends Controller
{
    // Halaman Utama (Dashboard)
    public function index(Request $request)
    {
        // 1. Pastikan $pasarDipilih selalu ada untuk menghindari error
        $pasarDipilih = $request->get('pasar', 'Pasar Manis');

        // 2. Data untuk Grafik dan Statistik
        $hargaHariIni = CatatanPangan::query()->with('komoditas')
            ->where('pasar', $pasarDipilih)
            ->where('tanggal_lapor', now()->format('Y-m-d'))
            ->select('komoditas_id', DB::raw('AVG(harga_harian) as avg_harga'), DB::raw('SUM(stok_tersedia) as total_stok'))
            ->groupBy('komoditas_id')
            ->get();

        $riwayatHarga = CatatanPangan::query()
            ->select('tanggal_lapor', DB::raw('AVG(harga_harian) as avg_harga'))
            ->where('pasar', $pasarDipilih)
            ->where('tanggal_lapor', '>=', now()->subDays(7)->format('Y-m-d'))
            ->groupBy('tanggal_lapor')
            ->orderBy('tanggal_lapor', 'asc')
            ->get();

        // 3. Kirim semua data ke view
        return view('dashboard', compact('hargaHariIni', 'riwayatHarga', 'pasarDipilih'));
    }

    // Menampilkan Form Input
    public function createInput()
    {
        $komoditas = Komoditas::all();
        return view('pedagang.input', compact('komoditas'));
    }

    // Menyimpan Data Input
    public function storeInput(Request $request)
    {
        $request->validate([
            'komoditas_id' => 'required|exists:komoditas,id',
            'harga_harian' => 'required|numeric|min:0',
            'stok_tersedia' => 'required|numeric|min:0',
        ]);

        $user = Auth::user();

        // Simpan ke database
        CatatanPangan::query()->create([
            'user_id' => Auth::id(),
            'komoditas_id' => $request->komoditas_id,
            'harga_harian' => $request->harga_harian,
            'stok_tersedia' => $request->stok_tersedia,
            'tanggal_lapor' => now()->format('Y-m-d'),
            'pasar' => $user->pasar ?? 'Pasar Manis'
        ]);

        return redirect()->back()->with('success', 'Data berhasil dilaporkan.');
    }
}
