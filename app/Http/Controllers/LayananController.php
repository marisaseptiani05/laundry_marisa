<?php
namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_layanan' => 'required|string|max:100',
            'harga_per_kg' => 'required|integer|min:1',
            'estimasi'     => 'required|string|max:50',
        ];
    }

    public function index()
    {
        return view('layanan.index', ['layanans' => Layanan::all()]);
    }

    public function create() { return view('layanan.form', ['layanan' => new Layanan]); }

    public function store(Request $request)
    {
        Layanan::create($request->validate($this->rules()));
        return redirect()->route('layanan.index')->with('ok', 'Layanan ditambahkan.');
    }

    public function edit(Layanan $layanan) { return view('layanan.form', compact('layanan')); }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($request->validate($this->rules()));
        return redirect()->route('layanan.index')->with('ok', 'Layanan diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->transaksis()->exists()) {
            return back()->with('error', 'Layanan tidak bisa dihapus karena sudah dipakai transaksi.');
        }
        $layanan->delete();
        return back()->with('ok', 'Layanan dihapus.');
    }
}