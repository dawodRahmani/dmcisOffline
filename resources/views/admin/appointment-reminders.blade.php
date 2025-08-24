@extends('admin.layouts.app')

@section('content')
    @livewire('appointment-reminders', ['showOnlyDropdown' => false])
@endsection