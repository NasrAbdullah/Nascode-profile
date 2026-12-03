@extends('admin.layouts.app')

@section('title', 'New Category')
@section('page-name', 'New Category')

@section('content')
<div class="categories-page">
    <div class="category-form-heading">
        <a href="{{ route('admin.categories.index') }}" class="category-back-link"><i class="fa-solid fa-arrow-left"></i> Back to categories</a>
        <div class="categories-kicker">BUILD YOUR STRUCTURE</div>
        <h1>Create a new <span>category.</span></h1>
        <p>Give your projects a clear identity and a place to belong.</p>
    </div>

    <div class="category-form-card">
        <div class="category-form-card-heading">
            <div class="category-form-heading-icon"><i class="fa-solid fa-folder-plus"></i></div>
            <div><h2>Category information</h2><p>Enter the details for your new category.</p></div>
        </div>

        @if($errors->any())
            <div class="categories-alert danger">Please review the highlighted fields and try again.</div>
        @endif

        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            @include('admin.categories.partials.form')
        </form>
    </div>
</div>
@endsection