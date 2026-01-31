<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Create Patient</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body{
      background:
        radial-gradient(900px 500px at 20% -10%, rgba(255,193,7,.18), transparent 60%),
        radial-gradient(900px 500px at 80% 0%, rgba(13,110,253,.15), transparent 55%),
        radial-gradient(700px 500px at 50% 110%, rgba(25,135,84,.12), transparent 55%),
        linear-gradient(180deg, #070a14, #0b1020);
      color:#e9ecef;
    }

    .lux-card{
      border:1px solid rgba(255,255,255,.12);
      background: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.04));
      backdrop-filter: blur(10px);
      box-shadow: 0 20px 60px rgba(0,0,0,.45);
      border-radius: 18px;
    }
    .lux-top{
      border-radius: 24px;
      overflow:hidden;
      position:relative;
    }
    .lux-top:before{
      content:"";
      position:absolute;
      inset:-2px;
      background:
        radial-gradient(600px 220px at 30% 10%, rgba(255,193,7,.22), transparent 60%),
        radial-gradient(480px 220px at 75% 30%, rgba(13,110,253,.18), transparent 60%);
      pointer-events:none;
    }
    .lux-top > .inner{ position:relative; }

    .lux-mark{
      width:46px;height:46px;border-radius:16px;
      background: linear-gradient(135deg, #ffd166, #ffea94);
      color:#141824;
      display:grid;place-items:center;
      font-weight:900;
      box-shadow: 0 14px 30px rgba(255,193,7,.18);
    }

    .text-muted-2{ color: rgba(255,255,255,.65)!important; }

    .lux-pill{
      border:1px solid rgba(255,255,255,.12)!important;
      background: rgba(0,0,0,.18)!important;
      backdrop-filter: blur(10px);
      color: rgba(255,255,255,.92)!important;
    }
    .lux-pill::placeholder{ color: rgba(255,255,255,.55)!important; }
    .lux-pill:focus{
      box-shadow: 0 0 0 .2rem rgba(255,193,7,.25) !important;
      border-color: rgba(255,193,7,.65) !important;
      outline: none;
    }

    /* Select + date visibility */
    select.lux-pill,
    input[type="date"].lux-pill{
      color-scheme: dark;
      font-weight: 600;
    }
    select.lux-pill option{
      background:#0b1020;
      color:#fff;
    }
    select.lux-pill option:checked{
      background:#d7b46a;
      color:#111827;
    }
    input[type="date"].lux-pill::-webkit-calendar-picker-indicator{
      filter: invert(1);
      opacity: 1;
      cursor: pointer;
    }

    .btn-gold{
      background: linear-gradient(135deg, #d7b46a, #f1d28a);
      border:none;
      color:#111827;
      font-weight:800;
      box-shadow: 0 14px 30px rgba(215,180,106,.20);
    }
    .btn-gold:hover{ filter: brightness(1.02); }
 /* ===== ONLY DATE BUTTON (ICON) WHITE ===== */
input[type="date"]::-webkit-calendar-picker-indicator,
input[type="datetime-local"]::-webkit-calendar-picker-indicator{
  filter: invert(1);     /* makes icon white */
  opacity: 1;
  cursor: pointer;
  color-scheme: light;

}


  </style>
</head>

<body>
<div class="container py-4 py-md-5">

  <!-- Header -->
  <div class="lux-card lux-top mb-4">
    <div class="inner p-3 p-md-4">
      <div class="d-flex flex-wrap gap-3 align-items-start justify-content-between">
        <div class="d-flex gap-3 align-items-center">
          <div class="lux-mark">CP</div>
          <div>
            <h1 class="h5 fw-bold mb-1">Create Patient</h1>
            <div class="text-muted-2 small">Add new patient information</div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <a href="/patients" class="btn btn-outline-light btn-sm lux-pill">Patients</a>
          <a href="/appointments" class="btn btn-outline-light btn-sm lux-pill">Appointments</a>
          <a href="/payments/create" class="btn btn-gold btn-sm px-3">Create Invoice</a>
        </div>
      </div>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger shadow-sm">
      <ul class="mb-0">
        @foreach($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- Form -->
  <div class="lux-card p-3 p-md-4">
    <form method="POST" action="{{ route('patients.store') }}">
      @csrf

      <div class="row g-3">

        <div class="col-md-4">
          <label class="form-label text-muted-2 small fw-semibold">Code</label>
          <input name="code" required placeholder="Patient code"
                 class="form-control form-control-sm lux-pill">
        </div>

        <div class="col-md-8">
          <label class="form-label text-muted-2 small fw-semibold">Full Name</label>
          <input name="full_name" required placeholder="Full name"
                 class="form-control form-control-sm lux-pill">
        </div>

        <div class="col-md-4">
          <label class="form-label text-muted-2 small fw-semibold">Gender</label>
          <select name="gender" class="form-select form-select-sm lux-pill">
            <option value="">-- Select --</option>
            <option value="F">F</option>
            <option value="M">M</option>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label text-muted-2 small fw-semibold">Date of Birth</label>
          <input type="date" name="dob" class="form-control form-control-sm lux-pill">
        </div>

        <div class="col-md-4">
          <label class="form-label text-muted-2 small fw-semibold">Phone</label>
          <input name="phone" placeholder="Phone number"
                 class="form-control form-control-sm lux-pill">
        </div>

        <div class="col-12">
          <label class="form-label text-muted-2 small fw-semibold">Address</label>
          <textarea name="address" rows="2" class="form-control lux-pill"
                    placeholder="Address..."></textarea>
        </div>

        <div class="col-12">
          <label class="form-label text-muted-2 small fw-semibold">Note</label>
          <textarea name="note" rows="3" class="form-control lux-pill"
                    placeholder="Note..."></textarea>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 mt-2">
          <a href="/patients" class="btn btn-outline-light btn-sm lux-pill">Cancel</a>
          <button class="btn btn-gold btn-sm px-3">Save</button>
        </div>

      </div>
    </form>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
