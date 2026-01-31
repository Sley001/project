<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Invoice {{ $payment->invoice_no }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background:
    radial-gradient(900px 500px at 20% -10%, rgba(255,193,7,.15), transparent 60%),
    radial-gradient(900px 500px at 80% 0%, rgba(13,110,253,.12), transparent 55%),
    linear-gradient(180deg, #070a14, #0b1020);
  color:#e9ecef;
}

/* Card */
.lux-card{
  border:1px solid rgba(255,255,255,.12);
  background: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.04));
  backdrop-filter: blur(10px);
  box-shadow: 0 20px 60px rgba(0,0,0,.45);
  border-radius: 18px;
}

/* Table */
.table-lux{
  border-radius: 14px;
  overflow: hidden;
  border: 1px solid rgba(255,255,255,.15);
}
.table-lux thead th{
  background: rgba(15,20,40,.95);
  color:#fff;
  font-weight: 700;
}
.table-lux td{
  background: rgba(0,0,0,.20);
  color:#fff;
}

/* Text */
.text-muted-2{ color: rgba(255,255,255,.65); }

/* Button */
.btn-gold{
  background: linear-gradient(135deg, #d7b46a, #f1d28a);
  border:none;
  color:#111827;
  font-weight:800;
}
.btn-gold:hover{ filter: brightness(1.05); }

/* Right align */
.right{text-align:right}
</style>
</head>

<body>
<div class="container py-4">

<div class="lux-card p-4">

  <!-- Header -->
  <div class="d-flex flex-wrap justify-content-between mb-3">
    <div>
      <h2 class="fw-bold mb-1">Invoice</h2>
      <div class="text-muted-2 small">Invoice No: <b>{{ $payment->invoice_no }}</b></div>
    </div>
    <div class="text-end">
      <div class="fw-semibold">Date</div>
      <div class="text-muted-2">{{ $payment->payment_date }}</div>
    </div>
  </div>

  <!-- Patient Info -->
  <div class="row g-3 mb-3">
    <div class="col-md-6">
      <div class="text-muted-2 small">Patient</div>
      <div class="fw-bold">
        {{ $payment->patient->full_name }} ({{ $payment->patient->code }})
      </div>
    </div>

    <div class="col-md-6 text-md-end">
      <div>Status: <b>{{ ucfirst($payment->status) }}</b></div>
      <div>Method: <b>{{ ucfirst($payment->payment_method) }}</b></div>
    </div>
  </div>

  <!-- Items Table -->
  <div class="table-responsive table-lux mb-3">
    <table class="table table-hover mb-0 align-middle">
      <thead>
        <tr>
          <th>Item</th>
          <th class="text-end">Qty</th>
          <th class="text-end">Unit</th>
          <th class="text-end">Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach($payment->items as $it)
        <tr>
          <td>{{ $it->item_name }}</td>
          <td class="text-end">{{ $it->qty }}</td>
          <td class="text-end">{{ number_format($it->unit_price,2) }}</td>
          <td class="text-end fw-semibold">{{ number_format($it->line_total,2) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <!-- Totals -->
  <div class="row justify-content-end">
    <div class="col-md-5">

      <div class="d-flex justify-content-between">
        <span>Subtotal</span>
        <b>{{ number_format($payment->subtotal,2) }}</b>
      </div>

      <div class="d-flex justify-content-between">
        <span>Discount</span>
        <b>
          {{ number_format($payment->discount_type === 'percent' 
            ? ($payment->subtotal * ($payment->discount_value/100)) 
            : $payment->discount_value,2) }}
        </b>
      </div>

      <div class="d-flex justify-content-between">
        <span>Tax</span>
        <b>{{ number_format($payment->tax_amount,2) }}</b>
      </div>

      <hr class="border-light">

      <div class="d-flex justify-content-between fs-5 fw-bold">
        <span>Total</span>
        <span>{{ number_format($payment->total_amount,2) }}</span>
      </div>

      <div class="d-flex justify-content-between">
        <span>Paid</span>
        <b>{{ number_format($payment->amount_paid,2) }}</b>
      </div>

      <div class="d-flex justify-content-between">
        <span>Change</span>
        <b>{{ number_format($payment->change_amount,2) }}</b>
      </div>

      <div class="d-flex justify-content-between">
        <span>Balance Due</span>
        <b class="text-warning">{{ number_format($payment->balance_due,2) }}</b>
      </div>

    </div>
  </div>

  <!-- Note -->
  @if($payment->note)
    <div class="mt-3">
      <div class="text-muted-2 small">Note</div>
      <div>{{ $payment->note }}</div>
    </div>
  @endif

  <!-- Footer -->
  <div class="d-flex justify-content-end mt-4 gap-2">
    <a href="{{ route('payments.create') }}" class="btn btn-outline-light btn-sm">
      + Create another invoice
    </a>
    <button onclick="window.print()" class="btn btn-gold btn-sm">
      Print Invoice
    </button>
  </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
