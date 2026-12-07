<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Laundry Mar')</title>

<style>
 :root{
  --primary:#0b7f8d; --primary-dark:#086470; --primary-soft:#e6f6f8;
  --navy:#14304a; --navy-light:#1d4468;
  --danger:#b3261e; --success:#1c7a46; --warning:#b86e00;
  --border:#dbe6ea; --bg:#f4f8f9;
 }
 *{box-sizing:border-box}
 body{margin:0;font-family:system-ui,sans-serif;background:var(--bg);color:var(--navy)}
 .wrap{display:flex;min-height:100vh}

 /* Sidebar */
 aside{width:230px;background:linear-gradient(180deg,var(--navy),var(--navy-light));color:#cfe0ea;padding:20px 14px;display:flex;flex-direction:column}
 aside h2{color:#fff;margin:0 0 20px;padding:0 12px;font-size:22px}
 aside h2 span{color:#4fd1c5}
 aside a{display:block;color:inherit;text-decoration:none;padding:10px 12px;border-radius:8px;margin-bottom:4px;transition:.2s}
 aside a:hover{background:#ffffff22;color:#fff}
 aside a.active{background:var(--primary);color:#fff;font-weight:600}
 aside .user{margin-top:auto;padding:14px 12px 10px;font-size:13px;border-top:1px solid #ffffff22}

 main{flex:1;padding:28px;overflow-x:auto}
 h1{margin-top:0;color:var(--primary-dark)}

 /* Card & tabel */
 .card{background:#fff;border:1px solid var(--border);border-top:4px solid var(--primary);border-radius:12px;padding:20px;margin-bottom:20px;box-shadow:0 4px 14px rgba(11,127,141,.08)}
 table{width:100%;border-collapse:collapse}
 th,td{padding:10px;border-bottom:1px solid var(--border);text-align:left}
 th{background:var(--primary-soft);color:var(--primary-dark)}
 tbody tr:hover{background:#f7fcfd}

 /* Form */
 input,select{width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;margin:4px 0 12px}
 input:focus,select:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(11,127,141,.15)}

 /* Tombol */
 .btn{background:var(--primary);color:#fff;border:0;border-radius:8px;padding:9px 14px;cursor:pointer;text-decoration:none;display:inline-block;transition:.2s}
 .btn:hover{background:var(--primary-dark)}
 .btn.red{background:var(--danger)} .btn.red:hover{background:#8f1d17}
 .btn.gray{background:#5d7488} .btn.gray:hover{background:#486074}
 .btn.green{background:var(--success)} .btn.green:hover{background:#155c35}

 /* Notifikasi */
 .ok{background:#dff3e7;color:var(--success);padding:10px 14px;border-radius:8px;margin-bottom:14px;border-left:4px solid var(--success)}
 .err{background:#fde7e5;color:var(--danger);padding:10px 14px;border-radius:8px;margin-bottom:14px;border-left:4px solid var(--danger)}

 /* Kartu statistik dashboard */
 .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px}
 .stats .card{margin-bottom:0}
 .stats .card:nth-child(4n+1){border-top-color:#0b7f8d}
 .stats .card:nth-child(4n+2){border-top-color:#f59e0b}
 .stats .card:nth-child(4n+3){border-top-color:#16a34a}
 .stats .card:nth-child(4n+4){border-top-color:#8b5cf6}
 .stat b{font-size:26px;display:block;color:var(--primary-dark)}

 /* Status */
 .Proses{color:var(--warning);background:#fff3df;padding:3px 10px;border-radius:999px;font-weight:700;font-size:13px}
 .Selesai{color:var(--success);background:#dff3e7;padding:3px 10px;border-radius:999px;font-weight:700;font-size:13px}

 /* Responsif: tablet & HP */
 @media (max-width:760px){
  .wrap{flex-direction:column}
  aside{width:100%;flex-direction:row;flex-wrap:wrap;align-items:center;gap:4px;padding:12px}
  aside h2{width:100%;margin:0 0 8px;padding:0 4px}
  aside a{margin-bottom:0;padding:8px 10px;font-size:14px}
  aside .user{margin-top:8px;width:100%;display:flex;justify-content:space-between;align-items:center;padding:10px 4px 0}
  aside .user div{margin-bottom:0 !important}
  main{padding:16px}
  .card{overflow-x:auto}
  table{min-width:600px}
 }
</style>
</head>
<body>
<div class="wrap">

 <aside>
  <h2>Laundry<span>Ku</span></h2>

  <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
  <a href="{{ route('layanan.index') }}" class="{{ request()->routeIs('layanan.*') ? 'active' : '' }}">Data Layanan</a>
  <a href="{{ route('transaksi.create') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">Transaksi Baru</a>
  <a href="{{ route('rekap') }}" class="{{ request()->routeIs('rekap') ? 'active' : '' }}">Rekap Transaksi</a>

  <div class="user">
   <div style="margin-bottom:10px">{{ auth()->user()->name }} ({{ auth()->user()->role }})</div>
   <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="btn gray">Keluar</button>
   </form>
  </div>
 </aside>

 <main>
  @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
  @if(session('error'))<div class="err">{{ session('error') }}</div>@endif
  @if($errors->any())
   <div class="err">
    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
   </div>
  @endif

  @yield('content')
 </main>

</div>

</body>
</html>