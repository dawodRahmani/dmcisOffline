@extends('admin.layouts.app') 

@section('content')
   
@livewire('treatment-show-fixed', ['patient' => $patient->id, 'treatmentPlan' => $treatmentPlan])

@endsection