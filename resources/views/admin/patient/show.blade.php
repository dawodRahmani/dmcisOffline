@extends('admin.layouts.app') 

@section('content')
   
@livewire('patient-show', ['patient' => $patient])


@endsection
