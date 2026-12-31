@extends('layouts.app')
@section('title', 'Schedule Maintenance')
@section('page-title', 'Schedule Maintenance')
@section('content')
    <div class="mb-6"><h2 class="text-2xl font-semibold">Schedule maintenance</h2><p class="mt-1 text-sm text-slate-500">Create a service or repair record.</p></div>
    @include('maintenance._form')
@endsection
