@extends('layouts.app')

@section('title', 'Edit product')
@section('page-title', 'Edit product')

@section('content')
    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-blue-700 hover:underline dark:text-blue-400">
            &larr; Back to products
        </a>
        <h1 class="mt-3 text-2xl font-semibold">Edit product</h1>
    </div>

    @include('products._form')
@endsection
