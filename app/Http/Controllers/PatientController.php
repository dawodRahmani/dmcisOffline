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

    public function treatmentShow($patient, $treatmentPlan = null)
    {
        abort_unless(auth()->user()->can('treatment_plan.view'), 403);

        $patientModel = Patient::findOrFail($patient);

        return view('admin.patient.treatment-show', [
            'patient' => $patientModel,
            'treatmentPlan' => $treatmentPlan,
        ]);
    }
}
