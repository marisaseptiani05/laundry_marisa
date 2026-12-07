@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1>Dashboard</h1>
<div class="stats">
 <div class="card stat">Total transaksi <b>{{ $total }}</b></div>
 <div class="card stat">Sedang diproses <b>{{ $proses }}</b></div>
 <div class="card stat">Selesai <b>{{ $selesai }}</b></div>
 <div class="card stat">Pendapatan <b>Rp{{ number_format($pendapatan, 0, ',', '.') }}</b></div>
</div>
@endsection