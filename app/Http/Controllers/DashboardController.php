<?php
namespace App\Http\Controllers;

use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'total'      => Transaksi::count(),
            'proses'     => Transaksi::where('status', 'Proses')->count(),
            'selesai'    => Transaksi::where('status', 'Selesai')->count(),
            'pendapatan' => Transaksi::where('status', 'Selesai')->sum('total_harga'),
        ]);
    }
}
