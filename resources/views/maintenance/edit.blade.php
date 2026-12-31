@extends('layouts.app')
@section('title', 'Edit Maintenance')
@section('page-title', 'Edit Maintenance')
@section('content')
    <div class="mb-6"><h2 class="text-2xl font-semibold">Edit maintenance record</h2><p class="mt-1 text-sm text-slate-500">Update schedule, cost, or completion status.</p></div>
    @include('maintenance._form')
@endsection
