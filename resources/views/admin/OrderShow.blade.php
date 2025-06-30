@extends('admin.layouts.app')

@section('content')
    <livewire:admin.order-show :lab="$laboratory" :order="$order" />
@endsection
