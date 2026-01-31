<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Daily Report</title>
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

    /* ===== CARDS ===== */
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

    /* ===== DATE INPUT FIX ===== */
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
    .form-control[type="date"].lux-pill:focus{
      box-shadow: 0 0 0 .2rem rgba(255,193,7,.25) !important;
      border-color: rgba(255,193,7,.65) !important;
      outline: none;
    }

    .lux-pill{
      border:1px solid rgba(255,255,255,.12)!important;
      background: rgba(0,0,0,.18)!important;
      backdrop-filter: blur(10px);
    }

    /* ===== TABLE (NO HOVER) ===== */
    .table-lux{
      border-color: rgba(255,255,255,.12)!important;
      background: rgba(0,0,0,.18);
      border-radius: 14px;
      overflow:hidden;
    }
    .table-lux thead th{
      background: rgba(10,15,30,.92)!important;
      color: rgba(255,255,255,.80)!important;
      border-bottom: 1px solid rgba(255,255,255,.10)!important;
    }
    .table-lux td,
    .table-lux th{
      border-color: rgba(255,255,255,.08)!important;
      color: rgba(255,255,255,.88);
      vertical-align: middle;
      white-space: nowrap;
    }
    /* REMOVE HOVER */
    .table-hover tbody tr:hover td,
    .table-hover tbody tr:hover th{
      background: transparent !important;
    }

    /* ===== BADGE ===== */
    .badge-soft{
      border:1px solid rgba(255,255,255,.14);
      background: rgba(255,255,255,.06);
      color: rgba(255,255,255,.86);
    }

    /* ===== KPI ===== */
    .kpi{
      border:1px solid rgba(255,255,255,.12);
      background: rgba(0,0,0,.18);
      border-radius: 14px;
      box-shadow: 0 10px 25px rgba(0,0,0,.25);
    }

    .btn-gold{
      background: linear-gradient(135deg, #d7b46a, #f1d28a);
      border:none;
      color:#111827;
      font-weight:800;
      box-shadow: 0 14px 30px rgba(215,180,106,.20);
    }
    .btn-gold:hover{ filter: brightness(1.02); }
    .table-lux .table{
  --bs-table-bg: transparent;                  /* remove white */
  --bs-table-color: rgba(255,255,255,.90);     /* readable text */
  --bs-table-border-color: rgba(255,255,255,.10);
  margin-bottom: 0;
}

/* Body cells background (so it doesn't look white) */
.table-lux .table tbody td{
  background: rgba(0,0,0,.22) !important;     /* dark glass */
}

/* Header already dark, keep it strong */
.table-lux .table thead th{
  background: rgba(10,15,30,.95) !important;
  color: rgba(255,255,255,.86) !important;
}

/* Remove hover completely */
.table-lux .table-hover tbody tr:hover td,
.table-lux .table-hover tbody tr:hover th{
  background: rgba(0,0,0,.22) !important;     /* keep same as normal */
}

/* Empty row message should not be on white bg */
.table-lux .table tbody tr td.text-center{
  background: rgba(0,0,0,.22) !important;
  color: rgba(255,255,255,.65) !important;
}

/* Optional: rounded corners look nicer */
.table-lux{
  border: 1px solid rgba(255,255,255,.12) !important;
  background: rgba(0,0,0,.18) !important;
  border-radius: 14px;
  overflow: hidden;
}
  </style>
</head>

<body>
<div class="container py-5">

  <!-- HEADER -->
  <div class="lux-card lux-top mb-4">
    <div class="inner p-4">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div class="d-flex align-items-center gap-3">
          <div class="lux-mark">DR</div>
          <div>
            <h1 class="h5 fw-bold mb-1">Daily Report</h1>
            <div class="text-muted-2 small">Appointments & Revenue overview</div>
          </div>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="d-flex align-items-center gap-2">
          <span class="text-muted-2 fw-semibold small">Date</span>
          <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm lux-pill">
          <button class="btn btn-gold btn-sm px-3">View</button>
        </form>
        <div class="d-flex justify-content-end gap-2 mt-3">
          <a href="/patients" class="btn btn-outline-light btn-sm lux-pill">Patients</a>
          <a href="/appointments" class="btn btn-outline-light btn-sm lux-pill">Appointments</a>
          <a href="/payments/create" class="btn btn-outline-light btn-sm lux-pill">Payment</a>
          <a href="/payments/create" class="btn btn-gold btn-sm px-3">+New Invoice</a>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- APPOINTMENTS -->
    <div class="col-lg-7">
      <div class="lux-card p-4 h-100">
        <h2 class="h6 fw-bold mb-3">Appointments <span class="text-muted-2">{{ $date }}</span></h2>

        <div class="d-flex flex-wrap gap-2 mb-3">
          @foreach($apptStats as $status => $total)
            <span class="badge badge-soft rounded-pill px-3 py-2">
              <strong>{{ $status }}</strong>: {{ $total }}
            </span>
          @endforeach
        </div>

        <div class="table-responsive table-lux">
          <table class="table  table mb-0">
            <thead>
              <tr>
                <th>Time</th>
                <th>Patient</th>
                <th>Status</th>
                <th>Reason</th>
              </tr>
            </thead>
            <tbody>
              @forelse($appointments as $a)
              <tr  >
                <td class="fw-semibold">{{ $a->appointment_time }}</td>
                <td>{{ $a->patient->full_name }}</td>
                <td>
                  <span class="badge badge-soft rounded-pill px-3 py-2">{{ $a->status }}</span>
                </td>
                <td class="text-muted-2">{{ $a->reason }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="4" class="text-center text-muted-2 py-4">No appointments</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- REVENUE -->
    <div class="col-lg-5">
      <div class="lux-card p-4">
        <h2 class="h6 fw-bold mb-3">Revenue <span class="text-muted-2">{{ $date }}</span></h2>

        <div class="d-grid gap-2 mb-3">
          <div class="kpi p-3 d-flex justify-content-between">
            <span class="text-muted-2 fw-semibold">Total Revenue</span>
            <span class="fw-bold">{{ number_format($revenue,2) }}</span>
          </div>
          <div class="kpi p-3 d-flex justify-content-between">
            <span class="text-muted-2 fw-semibold">Total Paid</span>
            <span class="fw-bold">{{ number_format($paidTotal,2) }}</span>
          </div>
          <div class="kpi p-3 d-flex justify-content-between">
            <span class="text-muted-2 fw-semibold">Balance Due</span>
            <span class="fw-bold">{{ number_format($balanceTotal,2) }}</span>
          </div>
        </div>

        <div class="table-responsive table-lux">
          <table class="table table mb-0">
            <thead>
              <tr>
                <th>Invoice</th>
                <th>Patient</th>
                <th>Status</th>
                <th class="text-end">Total</th>
                <th class="text-end">Paid</th>
                <th class="text-end">Balance</th>
              </tr>
            </thead>
            <tbody>
              @forelse($payments as $p)
              <tr>
                <td class="fw-semibold">{{ $p->invoice_no }}</td>
                <td>{{ $p->patient->full_name }}</td>
                <td>
                  <span class="badge badge-soft rounded-pill px-3 py-2">{{ $p->status }}</span>
                </td>
                <td class="text-end">{{ number_format($p->total_amount,2) }}</td>
                <td class="text-end">{{ number_format($p->amount_paid,2) }}</td>
                <td class="text-end fw-semibold">{{ number_format($p->balance_due,2) }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center text-muted-2 py-4">No payments</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
