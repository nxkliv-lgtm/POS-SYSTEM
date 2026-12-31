@extends('layouts.app')

@section('title', 'Add category')
@section('page-title', 'Add category')

@section('content')
    <div class="mb-6">
        <a href="{{ route('categories.index') }}" class="text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-300">
            &larr; Back to categories
        </a>
        <h2 class="mt-3 text-2xl font-semibold">Add category</h2>
    </div>

    @include('categories._form')
@endsection
