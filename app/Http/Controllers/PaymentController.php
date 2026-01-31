<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // GET /api/payments
    public function index(Request $request)
    {
        $q = Payment::with('patient')
            ->orderByDesc('payment_date');

        if ($request->filled('status')) $q->where('status', $request->status);
        if ($request->filled('method')) $q->where('payment_method', $request->method);
        if ($request->filled('from')) $q->whereDate('payment_date', '>=', $request->from);
        if ($request->filled('to')) $q->whereDate('payment_date', '<=', $request->to);

        return $q->paginate(15);
    }

    // POST /api/payments (create invoice + items)
   public function store(Request $request)
{
    // ✅ CLEAN EMPTY / INVALID ITEMS FIRST
        $items = collect($request->input('items', []))
        ->filter(function ($it) {
            $name = trim($it['item_name'] ?? '');
            $qty  = $it['qty'] ?? null;
            $up   = $it['unit_price'] ?? null;

            return $name !== '' && is_numeric($qty) && $qty > 0 && is_numeric($up) && $up > 0;
        })
        ->values()
        ->all();

    $request->merge(['items' => $items]);


    // ✅ VALIDATION
            $request->validate([
        'patient_id' => 'required|exists:patients,id',
        'payment_method' => 'required|string',

        'items' => 'required|array|min:1',
        'items.*.item_name' => 'required|string|max:255',
        'items.*.qty' => 'required|integer|min:1',
        'items.*.unit_price' => 'required|numeric|min:0.01',
    ]);



    // ✅ CALCULATE TOTALS
    $subtotal = 0;
    foreach ($items as $it) {
        $subtotal += $it['qty'] * $it['unit_price'];
    }

    $discount = 0;
    if ($request->discount_type === 'percent') {
        $discount = $subtotal * ($request->discount_value / 100);
    } else {
        $discount = $request->discount_value ?? 0;
    }
    if ($discount > $subtotal) $discount = $subtotal;

    $taxable = $subtotal - $discount;
    $tax = $taxable * (($request->tax_percent ?? 0) / 100);
    $total = $taxable + $tax;

    // ✅ SAVE PAYMENT
    $payment = Payment::create([
        'patient_id' => $request->patient_id,
        'payment_method' => $request->payment_method,
        'subtotal' => $subtotal,
        'discount' => $discount,
        'tax' => $tax,
        'total' => $total,
        'amount_paid' => $request->amount_paid ?? 0,
        'note' => $request->note,
    ]);

    // ✅ SAVE ITEMS
    foreach ($items as $it) {
        $payment->items()->create([
            'service_id' => $it['service_id'] ?? null,
            'item_name' => $it['item_name'],
            'qty' => $it['qty'],
            'unit_price' => $it['unit_price'],
            'line_total' => $it['qty'] * $it['unit_price'],
        ]);
    }

    return redirect()->route('payments.index')
        ->with('success', 'Invoice created successfully');
}

    // GET /api/payments/{payment}
    public function show(Payment $payment)
    {
        return $payment->load(['patient','items']);
    }
}
