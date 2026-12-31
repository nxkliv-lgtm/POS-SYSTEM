@extends('layouts.app')
@section('title', 'Edit Customer Due')
@section('page-title', 'Edit Customer Due')
@section('content')
    <div class="mb-6"><h2 class="text-2xl font-semibold">Edit due record</h2><p class="mt-1 text-sm text-slate-500">Update the due details. Received payments are preserved.</p></div>
    @include('customer-dues._form')
@endsection
