<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Laundry Mar</title>

<style>

 body{margin:0;min-height:100vh;
 display:grid;place-items:center;
 background:#f4f8f9;
 font-family:system-ui,sans-serif;
 color:#14304a}
 .box{background:#fff;border:1px solid #dbe6ea;border-radius:16px;padding:32px;width:100%;max-width:380px}
 input{width:100%;padding:10px;border:1px solid #dbe6ea;border-radius:8px;margin:4px 0 14px}
 button{width:100%;background:#0b7f8d;
 color:#fff;border:0;border-radius:8px;
 padding:11px;cursor:pointer}
 .err{color:#b3261e;margin-bottom:10px}
     </style>
  </head>
<body>

 <div class="box">

  <h1>Laundrymar</h1>

  <p>Masuk sebagai admin atau kasir</p>

  @error('email')<div class="err">{{ $message }}</div>@enderror
  <form method="POST" action="{{ url('/login') }}">

   @csrf

   <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
   
   <label>Password</label><input type="password" name="password" required>
   
   <button>Masuk</button>
  </form>

  <p style="font-size:12px;color:#5d7488">Uji: admin@laundry/admin123 — kasir@laundry/kasir123</p>
  <p style="font-size:14px">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
  </body>
</html>