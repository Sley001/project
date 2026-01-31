<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', now()->toDateString());

        // Appointments per day
        $appointments = Appointment::with('patient')
            ->whereDate('appointment_time', $date)
            ->orderBy('appointment_time')
            ->get();

        $apptStats = Appointment::selectRaw('status, COUNT(*) as total')
            ->whereDate('appointment_time', $date)
            ->groupBy('status')
            ->pluck('total','status');

        // Revenue per day (exclude void)
        $payments = Payment::with('patient')
            ->whereDate('payment_date', $date)
            ->where('status', '!=', 'void')
            ->orderByDesc('payment_date')
            ->get();

        $revenue = Payment::whereDate('payment_date', $date)
            ->where('status', '!=', 'void')
            ->sum('total_amount');

        $paidTotal = Payment::whereDate('payment_date', $date)
            ->where('status', '!=', 'void')
            ->sum('amount_paid');

        $balanceTotal = Payment::whereDate('payment_date', $date)
            ->where('status', '!=', 'void')
            ->sum('balance_due');

        return view('reports.index', compact(
            'date',
            'appointments',
            'apptStats',
            'payments',
            'revenue',
            'paidTotal',
            'balanceTotal'
        ));
    }
}

