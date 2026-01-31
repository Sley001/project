<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Appointments</title>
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

    .btn-gold{
      background: linear-gradient(135deg, #d7b46a, #f1d28a);
      border:none;
      color:#111827;
      font-weight:800;
      box-shadow: 0 14px 30px rgba(215,180,106,.20);
    }
    .btn-gold:hover{ filter: brightness(1.02); }

    .lux-pill{
      border:1px solid rgba(255,255,255,.12)!important;
      background: rgba(0,0,0,.18)!important;
      backdrop-filter: blur(10px);
      color: rgba(255,255,255,.90)!important;
    }
    .lux-pill::placeholder{ color: rgba(255,255,255,.55)!important; }
    .lux-pill:focus{
      box-shadow: 0 0 0 .2rem rgba(255,193,7,.25) !important;
      border-color: rgba(255,193,7,.65) !important;
      outline: none;
    }

    /* Date visibility */
    .form-control[type="date"].lux-pill{
      background-color: rgba(255,255,255,.12) !important;
      color: #ffffff !important;
      border: 1px solid rgba(255,255,255,.30) !important;
      font-weight: 700;
    }
    .form-control[type="date"].lux-pill::-webkit-calendar-picker-indicator{
      filter: invert(1);
      opacity: 1;
      cursor: pointer;
    }

    .table-lux{
      border: 1px solid rgba(255,255,255,.12) !important;
      background: rgba(0,0,0,.18) !important;
      border-radius: 14px;
      overflow: hidden;
    }
    .table-lux .table{
      --bs-table-bg: transparent;
      --bs-table-color: rgba(255,255,255,.90);
      --bs-table-border-color: rgba(255,255,255,.10);
      margin-bottom: 0;
    }
    .table-lux .table thead th{
      background: rgba(10,15,30,.95) !important;
      color: rgba(255,255,255,.86) !important;
      border-bottom: 1px solid rgba(255,255,255,.10) !important;
      white-space: nowrap;
    }
    .table-lux .table tbody td{
      background: rgba(0,0,0,.22) !important;
      white-space: nowrap;
      vertical-align: middle;
    }
    /* No hover */
    .table-hover tbody tr:hover td,
    .table-hover tbody tr:hover th{
      background: rgba(0,0,0,.22) !important;
    }

    .badge-soft{
      border:1px solid rgba(255,255,255,.14);
      background: rgba(255,255,255,.06);
      color: rgba(255,255,255,.86);
    }

    /* Pagination (Laravel links) */
    .pagination{
      --bs-pagination-bg: rgba(0,0,0,.18);
      --bs-pagination-border-color: rgba(255,255,255,.12);
      --bs-pagination-color: rgba(255,255,255,.85);
      --bs-pagination-hover-bg: rgba(255,255,255,.06);
      --bs-pagination-hover-color: rgba(255,255,255,.92);
      --bs-pagination-active-bg: #d7b46a;
      --bs-pagination-active-border-color: #d7b46a;
      --bs-pagination-active-color: #111827;
      --bs-pagination-disabled-bg: rgba(0,0,0,.12);
      --bs-pagination-disabled-color: rgba(255,255,255,.35);
    }
    .page-link{ backdrop-filter: blur(10px); }

    .link-darkbtn{
      border:1px solid rgba(255,255,255,.14);
      background: rgba(0,0,0,.18);
      color: rgba(255,255,255,.86);
    }
    .link-darkbtn:hover{
      background: rgba(255,255,255,.06);
      color: rgba(255,255,255,.92);
    }
    /* ===== FIX SELECT DROPDOWN VISIBILITY (DARK UI) ===== */

/* When dropdown opens (Chrome / Edge / Firefox) */
select.lux-pill option{
  background-color: #0b1020;     /* dark background */
  color: #ffffff;                /* white text */
}

/* Selected option */
select.lux-pill option:checked{
  background-color: #d7b46a !important; /* gold highlight */
  color: #111827 !important;
}

/* Hover option (some browsers) */
select.lux-pill option:hover{
  background-color: rgba(255,193,7,.25);
  color: #ffffff;
}

/* Improve select control itself */
select.lux-pill{
  background-color: rgba(255,255,255,.12) !important;
  color: #ffffff !important;
  font-weight: 600;
  color-scheme: dark; /* VERY IMPORTANT */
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
          <div class="lux-mark">AP</div>
          <div>
            <h1 class="h5 fw-bold mb-1">Appointments</h1>
            <div class="text-muted-2 small">Filter by date & status, manage schedule</div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <a href="/reports" class="btn btn-sm link-darkbtn lux-pill px-3">Daily Report</a>
          <a href="/patients" class="btn btn-outline-light btn-sm lux-pill">Patients</a>
          <a href="/payments/create" class="btn btn-sm link-darkbtn lux-pill px-3">Payment create</a>
          
        </div>
      </div>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success shadow-sm">
      {{ session('success') }}
    </div>
  @endif

  <!-- Filters -->
  <div class="lux-card p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('appointments.index') }}" class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label text-muted-2 small fw-semibold mb-1">Date</label>
        <input type="date" name="date" value="{{ request('date') }}" class="form-control form-control-sm lux-pill">
      </div>

      <div class="col-md-4">
        <label class="form-label text-muted-2 small fw-semibold mb-1">Status</label>
        <select name="status" class="form-select form-select-sm lux-pill">
          <option value="">-- all status --</option>
          @foreach(['pending','confirmed','completed','cancelled'] as $s)
            <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-gold btn-sm px-3 w-100">Filter</button>
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-light btn-sm lux-pill px-3 w-100">Reset</a>
      </div>
    </form>
  </div>

  <!-- Table -->
  <div class="lux-card p-3 p-md-4">
    <div class="table-responsive table-lux">
      <table class="table table align-middle">
        <thead>
          <tr>
            <th>Time</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Status</th>
            <th class="text-end">Action</th>
            
          </tr>
          
        </thead>
     
        <tbody>
          @forelse($appointments as $a)
            <tr>
              <td class="fw-semibold">{{ $a->appointment_time }}</td>
              <td>{{ $a->patient->full_name }}</td>
              <td class="text-muted-2">{{ $a->doctor?->name ?? '-' }}</td>
              <td>
                <span class="badge badge-soft rounded-pill px-3 py-2">{{ $a->status }}</span>
              </td>
              <td class="text-end">
                <a href="{{ route('appointments.edit',$a) }}" class="btn btn-sm btn-outline-light lux-pill px-3">Edit</a>

                <form method="POST" action="{{ route('appointments.destroy',$a) }}" class="d-inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger lux-pill px-3"
                    onclick="return confirm('Delete?')">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted-2 py-4">No appointments found</td>
            </tr>
            
          @endforelse
        </tbody>
        
      </table>
      
    </div>

    <div class="d-flex justify-content-end mt-3">
      {{ $appointments->links() }}
         <a href="{{ route('appointments.create') }}" class="btn btn-gold btn-sm px-3 ">+ New Appointment</a>
    </div>

    
   
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
