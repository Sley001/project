<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::orderBy('full_name')->paginate(10);
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:30|unique:patients,code',
            'full_name' => 'required|string|max:150',
            'gender' => 'nullable|string|max:10',
            'dob' => 'nullable|date',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        Patient::create($data);
        return redirect()->route('patients.index')->with('success','Patient created');
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'code' => 'required|string|max:30|unique:patients,code,'.$patient->id,
            'full_name' => 'required|string|max:150',
            'gender' => 'nullable|string|max:10',
            'dob' => 'nullable|date',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        $patient->update($data);
        return redirect()->route('patients.index')->with('success','Patient updated');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success','Patient deleted');
    }
}
