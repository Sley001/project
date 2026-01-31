<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $q = Appointment::with(['patient','doctor'])
            ->orderByDesc('appointment_time');

        if ($request->filled('status')) $q->where('status', $request->status);
        if ($request->filled('date')) $q->whereDate('appointment_time', $request->date);

        $appointments = $q->paginate(10)->withQueryString();

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        return view('appointments.create', [
            'patients' => Patient::orderBy('full_name')->get(),
            'doctors' => User::orderBy('name')->get(),

        ]);
    }

public function store(Request $request)
{
    $data = $request->validate([
        'patient_id' => ['required','integer','exists:patients,id'],
        'doctor_id' => ['nullable','integer','exists:users,id'],
        'appointment_time' => ['required','date'],
        'status' => ['required','in:pending,confirmed,completed,cancelled'],
        'reason' => ['nullable','string'],
    ]);

    Appointment::create($data);

    return redirect()->route('appointments.index')
        ->with('success','Appointment created');
}


    public function edit(Appointment $appointment)
    {
        return view('appointments.edit', [
            'appointment' => $appointment->load(['patient','doctor']),
            'patients' => Patient::orderBy('full_name')->get(),
            'doctors' => User::orderBy('name')->get(),

        ]);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'patient_id' => ['required','integer','exists:patients,id'],
            'doctor_id' => ['nullable','integer','exists:users,id'],
            'appointment_time' => ['required','date'],
            'status' => ['required','in:pending,confirmed,completed,cancelled'],
            'reason' => ['nullable','string'],
        ]);

        $appointment->update($data);

        return redirect()->route('appointments.index')->with('success','Appointment updated');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success','Appointment deleted');
    }
}

