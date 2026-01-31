<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Service;
use App\Models\Payment;
use App\Models\PaymentItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentUiController extends Controller
{
    public function create()
    {
        return view('payments.create', [
            'patients' => Patient::orderBy('full_name')->get(),
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => ['required','integer','exists:patients,id'],
            'appointment_id' => ['nullable','integer'], // no FK
            'payment_method' => ['required','string','max:20'],
            'discount_type' => ['required','in:fixed,percent'],
            'discount_value' => ['required','numeric','min:0'],
            'tax_percent' => ['required','numeric','min:0'],
            'amount_paid' => ['required','numeric','min:0'],
            'note' => ['nullable','string'],

            'items' => ['required','array','min:1'],
            'items.*.service_id' => ['nullable','integer','exists:services,id'],
            'items.*.item_name' => ['required','string','max:150'],
            'items.*.qty' => ['required','integer','min:1'],
            'items.*.unit_price' => ['required','numeric','min:0'],
        ]);

        $payment = DB::transaction(function () use ($data) {

            $subtotal = 0;
            foreach ($data['items'] as $it) {
                $subtotal += ($it['qty'] * $it['unit_price']);
            }

            $discount = 0;
            if ($data['discount_type'] === 'percent') {
                $discount = $subtotal * ($data['discount_value'] / 100);
            } else {
                $discount = $data['discount_value'];
            }
            if ($discount > $subtotal) $discount = $subtotal;

            $taxable = $subtotal - $discount;
            $taxAmount = $taxable * ($data['tax_percent'] / 100);
            $total = $taxable + $taxAmount;

            $paid = $data['amount_paid'];
            if ($paid >= $total) {
                $change = $paid - $total;
                $balance = 0;
                $status = 'paid';
            } elseif ($paid > 0) {
                $change = 0;
                $balance = $total - $paid;
                $status = 'partial';
            } else {
                $change = 0;
                $balance = $total;
                $status = 'unpaid';
            }

            $year = now()->format('Y');
            $next = (Payment::max('id') ?? 0) + 1;
            $invoiceNo = 'INV-' . $year . '-' . str_pad((string)$next, 5, '0', STR_PAD_LEFT);

            $payment = Payment::create([
                'invoice_no' => $invoiceNo,
                'patient_id' => $data['patient_id'],
                'appointment_id' => $data['appointment_id'] ?? null,
                'payment_date' => now(),

                'subtotal' => $subtotal,
                'discount_type' => $data['discount_type'],
                'discount_value' => $data['discount_value'],
                'tax_percent' => $data['tax_percent'],
                'tax_amount' => $taxAmount,

                'total_amount' => $total,
                'amount_paid' => $paid,
                'change_amount' => $change,
                'balance_due' => $balance,

                'payment_method' => $data['payment_method'],
                'status' => $status,
                'note' => $data['note'] ?? null,

                
            ]);

            foreach ($data['items'] as $it) {
                PaymentItem::create([
                    'payment_id' => $payment->id,
                    'service_id' => $it['service_id'] ?? null,
                    'item_name' => $it['item_name'],
                    'qty' => $it['qty'],
                    'unit_price' => $it['unit_price'],
                    'line_total' => $it['qty'] * $it['unit_price'],
                ]);
            }

            return $payment;
        });

        return redirect()->route('payments.show', $payment->id);
    }

    public function show(Payment $payment)
    {
        return view('payments.show', [
            'payment' => $payment->load(['patient','items']),
        ]);
    }
}
