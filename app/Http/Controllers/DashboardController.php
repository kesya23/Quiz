<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'jumlahPelanggan' => Pelanggan::count(),
            'jumlahLayanan' => Layanan::count(),
            'jumlahTransaksi' => Transaksi::count(),
            'jumlahUser' => User::count(),
            'totalPendapatan' => (int) Transaksi::sum('trans_total'),
            'transaksiTerbaru' => Transaksi::with(['pelanggan', 'layanan'])
                ->orderByDesc('trans_id')->limit(5)->get(),
        ]);
    }
}
