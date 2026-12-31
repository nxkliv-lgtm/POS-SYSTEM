@extends('layouts.app')
@section('title', 'Record Customer Due')
@section('page-title', 'Record Customer Due')
@section('content')
    <div class="mb-6"><h2 class="text-2xl font-semibold">Record customer due</h2><p class="mt-1 text-sm text-slate-500">Add an amount owed by a customer.</p></div>
    @include('customer-dues._form')
@endsection
