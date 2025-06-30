@extends('admin.layouts.app')

@section('content')
    <livewire:admin.order-edit :lab="$laboratory" :order="$order" />
@endsection
