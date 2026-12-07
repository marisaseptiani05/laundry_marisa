@extends('layouts.app')
@section('title', 'Transaksi Baru')
@section('content')
<h1>Transaksi Baru</h1>
<div class="card" style="max-width:520px">
<form method="POST" action="{{ route('transaksi.store') }}">
 @csrf
 <label>Nama pelanggan</label><input name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required>
 <label>No. HP</label><input name="no_hp" value="{{ old('no_hp') }}" required>
 <label>Jenis layanan</label>
 <select name="layanan_id" required>
  @foreach($layanans as $l)
   <option value="{{ $l->id }}">{{ $l->nama_layanan }} - Rp{{ number_format($l->harga_per_kg, 0, ',', '.') }}/kg ({{ $l->estimasi }})</option>
  @endforeach
 </select>
 <label>Berat (kg)</label><input type="number" step="0.1" min="0.1" name="berat" value="{{ old('berat') }}" required>
 <button class="btn">Simpan transaksi</button>
</form>
</div>
@endsection