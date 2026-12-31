@extends('layouts.app')
@section('title', 'Review Customer Request')
@section('page-title', 'Review Customer Request')
@section('content')
    <div class="mb-6"><h2 class="text-2xl font-semibold">Review customer request</h2><p class="mt-1 text-sm text-slate-500">Update its status and record the response.</p></div>
    @include('customer-requests._form')
@endsection
