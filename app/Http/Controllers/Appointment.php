<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratory;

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

    public function labServices(Laboratory $laboratory)
    {
        return view('admin.LabServices', compact('laboratory'));
    }

    public function labOrders(Laboratory $laboratory)
    {
        return view('admin.LabOrders', compact('laboratory'));
    }

    public function labOrderShow(Laboratory $laboratory, \App\Models\LabOrder $order)
    {
        return view('admin.OrderShow', ['laboratory' => $laboratory, 'order' => $order]);
    }

    public function labOrderEdit(Laboratory $laboratory, \App\Models\LabOrder $order)
    {
        return view('admin.OrderEdit', ['laboratory' => $laboratory, 'order' => $order]);
    }
}
