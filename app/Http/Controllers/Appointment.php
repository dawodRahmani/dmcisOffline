<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Appointment extends Controller
{
    public function index(){
        return view('admin.Appointment');


    }

    public function Services(){
        return view('admin.Services');


    }

    public function Users(){
        return view('admin.Users');
    }
    public function treatmentPlan($id){
        return view('admin.treatment-plan', compact('id'));
    }

    public function editTreatmentPlan($planId)
    {
        return view('admin.treatment-plan-edit', ['planId' => $planId]);
    }
    public function expense(){
        return view('admin.expense');
    }

    public function laboratories()
    {
        return view('admin.Laboratories');
    }
}
