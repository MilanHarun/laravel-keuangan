<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard dengan ringkasan keuangan dan diagram.
     */
    public function index()
    {
        // 1. Total Pemasukan & Pengeluaran
        $totalPemasukan = Transaksi::where('jenis_transaksi', 'Masuk')->sum('nominal');
        $totalPengeluaran = Transaksi::where('jenis_transaksi', 'Keluar')->sum('nominal');

        // 2. Sisa Saldo
        $sisaSaldo = $totalPemasukan - $totalPengeluaran;

        // 3. Detail Total Pemasukan berdasarkan Kategori
        $detailPemasukan = Transaksi::select('kategori', DB::raw('SUM(nominal) as sum_total'))
            ->where('jenis_transaksi', 'Masuk')
            ->groupBy('kategori')
            ->get();

        // 4. Detail Total Pengeluaran berdasarkan Kategori
        $detailPengeluaran = Transaksi::select('kategori', DB::raw('SUM(nominal) as sum_total'))
            ->where('jenis_transaksi', 'Keluar')
            ->groupBy('kategori')
            ->get();

        // 5. Data untuk Diagram Lingkaran (Pengeluaran Terbanyak)
        $pengeluaranTerbanyak = $detailPengeluaran->map(function ($item) use ($totalPengeluaran) {
            $percentage = ($totalPengeluaran > 0) ? ($item->sum_total / $totalPengeluaran) * 100 : 0;
            return [
                'kategori' => $item->kategori,
                'nominal' => $item->sum_total,
                'persentase' => round($percentage, 1),
            ];
        })->sortByDesc('nominal');

        $chartLabels = $pengeluaranTerbanyak->pluck('kategori');
        $chartData = $pengeluaranTerbanyak->pluck('nominal');
        $chartBackgroundColors = [
            '#4e73df', // Biru
            '#1cc88a', // Hijau
            '#36b9cc', // Biru Muda
            '#f6c23e', // Kuning
            '#e74a3b', // Merah
            // Tambahkan lebih banyak warna jika perlu
        ];

        return view('dashboard.index', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'sisaSaldo',
            'detailPemasukan',
            'detailPengeluaran',
            'pengeluaranTerbanyak',
            'chartLabels',
            'chartData',
            'chartBackgroundColors'
        ));
    }

}

