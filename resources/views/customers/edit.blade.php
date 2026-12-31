@extends('layouts.app')
@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer')
@section('content')
    <div class="mb-6"><h2 class="text-2xl font-semibold">Edit customer</h2><p class="mt-1 text-sm text-slate-500">Update customer contact details.</p></div>
    @include('customers._form')
@endsection
