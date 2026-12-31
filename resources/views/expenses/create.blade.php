@extends('layouts.app')
@section('title', 'Record Expense')
@section('page-title', 'Record Expense')
@section('content')
    <div class="mb-6"><h2 class="text-2xl font-semibold">Record an expense</h2><p class="mt-1 text-sm text-slate-500">Add a store cost to your expense ledger.</p></div>
    @include('expenses._form')
@endsection
