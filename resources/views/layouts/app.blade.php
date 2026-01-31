<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>@yield('title','Clinic MS')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:Arial;margin:0;background:#f6f7fb}
    header{background:#111827;color:#fff;padding:14px 18px;display:flex;justify-content:space-between;align-items:center}
    nav a{color:#fff;text-decoration:none;margin-right:12px}
    nav a:hover{text-decoration:underline}
    .wrap{max-width:1050px;margin:18px auto;padding:0 14px}
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:14px}
    .btn{padding:8px 12px;border:1px solid #ddd;background:#fff;cursor:pointer;border-radius:8px;text-decoration:none;display:inline-block}
    .btn:hover{background:#f3f4f6}
    table{width:100%;border-collapse:collapse}
    th,td{border:1px solid #e5e7eb;padding:8px;text-align:left}
    .row{display:flex;gap:10px;flex-wrap:wrap}
    .msg{padding:10px;border-radius:8px;margin:10px 0}
    .success{background:#ecfdf5;border:1px solid #10b981}
    .error{background:#fef2f2;border:1px solid #ef4444}
    input,select,textarea{padding:8px;border:1px solid #d1d5db;border-radius:8px;width:100%}
    .right{text-align:right}
  </style>
  @stack('head')
</head>
<body>
<header>
  <div><b>Clinic Management System</b></div>
  <nav>
    <a href="/patients">Patients</a>
    <a href="/appointments">Appointments</a>
    <a href="/payments/create">Payments</a>
    <a href="/reports">Reports</a>
  </nav>
</header>

<div class="wrap">
  @if(session('success'))
    <div class="msg success">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="msg error">
      <ul style="margin:0;padding-left:18px">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    @yield('content')
  </div>
</div>

@stack('scripts')
</body>
</html>
