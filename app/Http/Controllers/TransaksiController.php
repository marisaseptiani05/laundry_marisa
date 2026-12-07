<?php
namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function create()
    {
        return view('transaksi.create', ['layanans' => Layanan::all()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp'          => 'required|string|max:20',
            'layanan_id'     => 'required|exists:layanans,id',
            'berat'          => 'required|numeric|min:0.1',
        ]);

        $layanan = Layanan::findOrFail($data['layanan_id']);
        $data['total_harga'] = (int) round($layanan->harga_per_kg * $data['berat']);
        $data['status']  = 'Proses';
        $data['user_id'] = $request->user()->id;

        Transaksi::create($data);
        return redirect()->route('rekap')->with('ok', 'Transaksi tersimpan.');
    }

    public function rekap(Request $request)
    {
        $rows = Transaksi::with('layanan', 'kasir')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->get();

        return view('transaksi.rekap', ['rows' => $rows, 'total' => $rows->sum('total_harga')]);
    }

    public function selesai(Transaksi $transaksi)
    {
        $transaksi->update(['status' => 'Selesai']);
        return back()->with('ok', 'Status diubah menjadi Selesai.');
    }
}