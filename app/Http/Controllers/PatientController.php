<?php

namespace App\Http\Controllers;

use App\Models\Patient;

class PatientController extends Controller
{
    public function index()
    {
        return view('admin.patient.index'
        );
    }

    public function patientsShow($id)
    {
        $patient = Patient::findOrFail($id);

        return view('admin.patient.show', [
            'patient' => $patient,
        ]);
    }
}
