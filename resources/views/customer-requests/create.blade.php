@extends('layouts.app')
@section('title', 'Log Customer Request')
@section('page-title', 'Log Customer Request')
@section('content')
    <div class="mb-6"><h2 class="text-2xl font-semibold">Log customer request</h2><p class="mt-1 text-sm text-slate-500">Capture a customer question, issue, or follow-up.</p></div>
    @include('customer-requests._form')
@endsection
