@extends('admin.layouts.app')

@section('title', 'Edit Category')
@section('page-name', 'Edit Category')

@section('content')
<div class="categories-page">
    <div class="category-form-heading">
        <a href="{{ route('admin.categories.index') }}" class="category-back-link"><i class="fa-solid fa-arrow-left"></i> Back to categories</a>
        <div class="categories-kicker">REFINE YOUR STRUCTURE</div>
        <h1>Edit <span>{{ $category->name_en }}.</span></h1>
        <p>Update this category and keep your portfolio organized.</p>
    </div>

    <div class="category-form-card">
        <div class="category-form-card-heading">
            <div class="category-form-heading-icon"><i class="fa-solid fa-folder-open"></i></div>
            <div>
                <h2>Update category information</h2>
                <p>{{ $category->projects_count }} projects currently use this category.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="categories-alert danger">Please review the highlighted fields and try again.</div>
        @endif

        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('admin.categories.partials.form', ['category' => $category])
        </form>
    </div>
</div>
@endsection