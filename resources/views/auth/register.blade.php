<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - SIM Laundry</title>
<style>
 body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f4f8f9;font-family:system-ui,sans-serif;color:#14304a;padding:16px}
 .box{background:#fff;border:1px solid #dbe6ea;border-radius:16px;padding:32px;width:100%;max-width:380px}
 input{width:100%;padding:10px;border:1px solid #dbe6ea;border-radius:8px;margin:4px 0 14px}
 button{width:100%;background:#0b7f8d;color:#fff;border:0;border-radius:8px;padding:11px;cursor:pointer}
 .err{color:#b3261e;margin-bottom:10px;font-size:14px}
</style>
</head>
<body>
 <div class="box">
  <h1>Daftar Akun Kasir</h1>
  @foreach($errors->all() as $e)<div class="err">{{ $e }}</div>@endforeach
  <form method="POST" action="{{ url('/register') }}">
   @csrf
   <label>Nama</label><input name="name" value="{{ old('name') }}" required>
   <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
   <label>Password</label><input type="password" name="password" required>
   <label>Ulangi password</label><input type="password" name="password_confirmation" required>
   <button>Daftar</button>
  </form>
  <p style="font-size:14px">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
 </div>
</body>
</html>