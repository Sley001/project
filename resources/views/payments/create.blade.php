<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Create Invoice</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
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

/* Card */
.lux-card{
  border:1px solid rgba(255,255,255,.12);
  background: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.04));
  backdrop-filter: blur(10px);
  box-shadow: 0 20px 60px rgba(0,0,0,.45);
  border-radius: 18px;
}

/* Inputs */
.lux-pill{
  border:1px solid rgba(255,255,255,.12)!important;
  background: rgba(0,0,0,.18)!important;
  color:#fff!important;
}
.lux-pill::placeholder{ color: rgba(255,255,255,.55)!important; }
.lux-pill:focus{
  box-shadow: 0 0 0 .2rem rgba(255,193,7,.25) !important;
  border-color: rgba(255,193,7,.65) !important;
}

/* Date icon */
input[type="date"]::-webkit-calendar-picker-indicator,
input[type="datetime-local"]::-webkit-calendar-picker-indicator{
  filter: invert(1);
  opacity: 1;
}

/* Table */
.table-lux{
  border:1px solid rgba(255,255,255,.12);
  background: rgba(0,0,0,.20);
  border-radius: 14px;
  overflow:hidden;
}
.table-lux thead th{
  background:#0b1020;
  color:#fff;
}
.table-lux td{
  background: rgba(0,0,0,.18);
  color:#fff;
}

/* Buttons */
.btn-gold{
  background: linear-gradient(135deg, #d7b46a, #f1d28a);
  border:none;
  color:#111827;
  font-weight:800;
}
.btn-gold:hover{ filter: brightness(1.05); }

.right{text-align:right}
/* ===== SELECT DROPDOWN HIGH CONTRAST FIX ===== */

/* Select input itself */
select{
  background: rgba(255,255,255,.18) !important;
  color: #ffffff !important;
  border: 1px solid rgba(255,255,255,.45) !important;
  font-weight: 700;
}

/* Dropdown options panel (when open) */
select option{
  background-color: #ffffff !important;   /* WHITE dropdown */
  color: #111111 !important;              /* DARK text */
  font-weight: 600;
}

/* Selected option highlight */
select option:checked{
  background-color: #ffd166 !important;   /* GOLD highlight */
  color: #111111 !important;
}

/* Hover option */
select option:hover{
  background-color: #ffe9a8 !important;
  color: #111111 !important;
}

/* Force browser to treat select as light UI */
select{
  color-scheme: light;
}


</style>
</head>

<body>
<div class="container py-4">

<h2 class="fw-bold mb-3">Create Invoice (Payment)</h2>

<a href="/reports" class="btn btn-sm link-darkbtn lux-pill  fw-bold mb-2">Daily Report</a>
<br>
<br>
@if ($errors->any())
<div class="alert alert-danger">
<ul class="mb-0">
@foreach ($errors->all() as $e)
<li>{{ $e }}</li>
@endforeach
</ul>
</div>
@endif

<form method="POST" action="{{ route('payments.store') }}">
@csrf

<!-- Patient & Method -->
<div class="lux-card p-3 mb-3">
  <div class="row g-3">
    <div class="col-md-8">
      <label class="form-label">Patient</label>
      <select name="patient_id" class="form-select lux-pill" required>
        <option value="">-- Select patient --</option>
        @foreach($patients as $p)
          <option value="{{ $p->id }}">{{ $p->code }} - {{ $p->full_name }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Payment Method</label>
      <select name="payment_method" class="form-select lux-pill" required>
        <option value="cash">cash</option>
        <option value="card">card</option>
        <option value="bank">bank</option>
        <option value="aba">aba</option>
        <option value="wing">wing</option>
      </select>
    </div>
  </div>
</div>

<!-- Discount -->
<div class="lux-card p-3 mb-3">
  <div class="row g-3">
    <div class="col-md-3">
      <label>Discount Type</label>
      <select name="discount_type" id="discount_type" class="form-select lux-pill">
        <option value="fixed">fixed</option>
        <option value="percent">percent</option>
      </select>
    </div>

    <div class="col-md-3">
      <label>Discount Value</label>
      <input type="number" name="discount_value" id="discount_value" value="10" class="form-control lux-pill">
    </div>

    <div class="col-md-3">
      <label>Tax %</label>
      <input type="number" step="0.01" name="tax_percent" id="tax_percent" value="5" class="form-control lux-pill">
    </div>

    <div class="col-md-3">
      <label>Amount Paid</label>
      <input type="number" step="0.01" name="amount_paid" id="amount_paid" value="0" class="form-control lux-pill">
    </div>
  </div>

  <label class="mt-2">Note</label>
  <textarea name="note" rows="2" class="form-control lux-pill"></textarea>
</div>

<!-- Items -->
<div class="lux-card p-3 mb-3">
  <h5 class="fw-bold mb-2">Items</h5>

  <div class="table-responsive table-lux">
    <table id="itemsTable" class="table table-hover mb-0">
      <thead>
        <tr>
          <th style="width:35%">Service</th>
          <th>Item name</th>
          <th style="width:10%">Qty</th>
          <th style="width:15%">Unit price</th>
          <th style="width:15%" class="text-end">Line total</th>
          <th style="width:8%"></th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

  <button type="button" id="btnAdd" class="btn btn-gold btn-sm mt-3">+ Add Item</button>
</div>

<!-- Summary -->
<div class="lux-card p-3 mb-3">
  <h5 class="fw-bold mb-2">Summary</h5>

  <div class="row text-end g-2">
    <div class="col-md-3">Subtotal: <b id="subtotal">0.00</b></div>
    <div class="col-md-3">Discount: <b id="discount">0.00</b></div>
    <div class="col-md-3">Tax: <b id="tax">0.00</b></div>
    <div class="col-md-3">Total: <b id="total">0.00</b></div>
  </div>

  <div class="text-end mt-3">
    <button type="submit" class="btn btn-gold px-4">Save Invoice</button>
  </div>
</div>

</form>
</div>

<!-- JS stays SAME -->
<script>
  function money(n){ return (Math.round(n*100)/100).toFixed(2); }

  let rowIndex = 0;

  function addRow(){
    const tbody = document.querySelector('#itemsTable tbody');
    const tr = document.createElement('tr');
    const i = rowIndex++;

    tr.innerHTML = `
      <td>
        <select name="items[${i}][service_id]" class="form-select lux-pill">
          <option value="">-- custom --</option>
        </select>
      </td>

      <td>
        <input class="item_name form-control lux-pill" name="items[${i}][item_name]" placeholder="Item name">
      </td>

      <td>
        <input class="qty form-control lux-pill" type="number" min="1" value="1" name="items[${i}][qty]">
      </td>

      <td>
        <input class="unit_price form-control lux-pill" type="number" step="0.01" min="0" value="0" name="items[${i}][unit_price]" placeholder="0.00">
      </td>

      <td class="text-end"><span class="line_total">0.00</span></td>

      <td class="text-end">
        <button type="button" class="btn btn-sm btn-outline-danger btnRemove">x</button>
      </td>
    `;

    tbody.appendChild(tr);

    tr.querySelector('.qty').addEventListener('input', recalc);
    tr.querySelector('.unit_price').addEventListener('input', recalc);
    tr.querySelector('.btnRemove').addEventListener('click', () => {
      tr.remove();
      recalc();
    });

    recalc();
  }

  function recalc(){
    let subtotal = 0;
    document.querySelectorAll('#itemsTable tbody tr').forEach(tr => {
      const qty = parseFloat(tr.querySelector('.qty').value || 0);
      const up  = parseFloat(tr.querySelector('.unit_price').value || 0);
      const line = qty * up;
      tr.querySelector('.line_total').innerText = money(line);
      subtotal += line;
    });

    const discountType = document.getElementById('discount_type').value;
    const discountValue = parseFloat(document.getElementById('discount_value').value || 0);

    let discount = (discountType === 'percent')
      ? subtotal * (discountValue/100)
      : discountValue;

    if (discount > subtotal) discount = subtotal;

    const taxable = subtotal - discount;
    const taxPercent = parseFloat(document.getElementById('tax_percent').value || 0);
    const tax = taxable * (taxPercent/100);
    const total = taxable + tax;

    document.getElementById('subtotal').innerText = money(subtotal);
    document.getElementById('discount').innerText = money(discount);
    document.getElementById('tax').innerText = money(tax);
    document.getElementById('total').innerText = money(total);
  }

  document.addEventListener('DOMContentLoaded', () => {
    addRow();
    document.getElementById('btnAdd').addEventListener('click', addRow);

    const form = document.querySelector('form');
    form.addEventListener('submit', (e) => {
      document.querySelectorAll('#itemsTable tbody tr').forEach(tr => {
        const name = (tr.querySelector('.item_name').value || '').trim();
        const qty  = parseFloat(tr.querySelector('.qty').value || 0);
        const up   = parseFloat(tr.querySelector('.unit_price').value || 0);

        if (!name || qty <= 0 || up <= 0) tr.remove();
      });

      if (document.querySelectorAll('#itemsTable tbody tr').length === 0) {
        e.preventDefault();
        alert('Please add at least 1 valid item (name + qty + unit price).');
      }
    });

    ['discount_type','discount_value','tax_percent'].forEach(id=>{
      document.getElementById(id).addEventListener('input', recalc);
      document.getElementById(id).addEventListener('change', recalc);
    });
  });
</script>

</body>
</html>
