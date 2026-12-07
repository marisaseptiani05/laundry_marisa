@extends('layouts.app')
@section('title', 'Data Layanan')
@section('content')

<h1>Data Layanan</h1>

@if(auth()->user()->role === 'admin')
    <a class="btn" href="{{ route('layanan.create') }}">+ Tambah Layanan</a>
@endif

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Layanan</th>
                <th>Harga/kg</th>
                <th>Estimasi</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($layanans as $l)
                <tr>
                    <td>{{ $l->nama_layanan }}</td>
                    <td>Rp{{ number_format($l->harga_per_kg, 0, ',', '.') }}</td>
                    <td>{{ $l->estimasi }}</td>
                    @if(auth()->user()->role === 'admin')
                        <td>
                            <a class="btn" href="{{ route('layanan.edit', $l) }}">Ubah</a>
                            <form method="POST" action="{{ route('layanan.destroy', $l) }}" style="display:inline" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn red">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 4 : 3 }}">Belum ada layanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection