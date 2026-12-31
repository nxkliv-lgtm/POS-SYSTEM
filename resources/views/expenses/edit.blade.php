@extends('layouts.app')
@section('title', 'Edit Expense')
@section('page-title', 'Edit Expense')
@section('content')
    <div class="mb-6"><h2 class="text-2xl font-semibold">Edit expense</h2><p class="mt-1 text-sm text-slate-500">Update this expense record.</p></div>
    @include('expenses._form')
@endsection
