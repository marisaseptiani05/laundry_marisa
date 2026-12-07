@extends('layouts.app')
@section('title', 'Rekap Transaksi')
@section('content')
<h1>Rekap Transaksi</h1>
<div class="card">
<form method="GET" style="max-width:240px">
 <label>Filter status</label>
 <select name="status" onchange="this.form.submit()">
  <option value="">Semua</option>
  <option value="Proses" @selected(request('status') === 'Proses')>Proses</option>
  <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
 </select>
</form>
<table>
 <tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th>No. HP</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th><th></th></tr>
 @forelse($rows as $r)
 <tr>
  <td>#{{ $r->id }}</td>
  <td>{{ $r->created_at->format('d/m/Y') }}</td>
  <td>{{ $r->nama_pelanggan }}</td>
  <td>{{ $r->no_hp }}</td>
  <td>{{ $r->layanan->nama_layanan }}</td>
  <td>{{ $r->berat }} kg</td>
  <td>Rp{{ number_format($r->total_harga, 0, ',', '.') }}</td>
  <td class="{{ $r->status }}">{{ $r->status }}</td>
  <td>
   @if($r->status === 'Proses')
   <form method="POST" action="{{ route('transaksi.selesai', $r) }}">@csrf @method('PATCH')<button class="btn">Tandai selesai</button></form>
   @endif
  </td>
 </tr>
 @empty
 <tr><td colspan="9">Belum ada transaksi.</td></tr>
 @endforelse
</table>
<h3>Total: Rp{{ number_format($total, 0, ',', '.') }}</h3>
</div>
@endsection