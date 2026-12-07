@extends('layouts.app')
@section('title', 'Form Layanan')
@section('content')

<h1>{{ $layanan->exists ? 'Ubah' : 'Tambah' }} Layanan</h1>

<div class="card" style="max-width:480px">

<form method="POST" action="{{ $layanan->exists ? route('layanan.update', $layanan) : route('layanan.store') }}">
 @csrf

 @if($layanan->exists) @method('PUT') @endif

 <label>Nama layanan</label>

 <input name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required>
 <label>Harga per kg (Rp)</label>
 <input type="number" name="harga_per_kg" value="{{ old('harga_per_kg', $layanan->harga_per_kg) }}" required>
 <label>Estimasi selesai</label>
 <input name="estimasi" value="{{ old('estimasi', $layanan->estimasi) }}" placeholder="mis. 1-2 hari" required>
 <button class="btn">Simpan</button>
 <a class="btn gray" href="{{ route('layanan.index') }}">Batal</a>

    </form>
  </div>
@endsection