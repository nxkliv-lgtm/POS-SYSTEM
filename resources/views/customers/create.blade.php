@extends('layouts.app')
@section('title', 'Add Customer')
@section('page-title', 'Add Customer')
@section('content')
    <div class="mb-6"><h2 class="text-2xl font-semibold">Add customer</h2><p class="mt-1 text-sm text-slate-500">Create a customer profile for sales and due tracking.</p></div>
    @include('customers._form')
@endsection
