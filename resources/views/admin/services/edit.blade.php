@extends('admin.layouts.app')

@section('title', 'Edit Service')
@section('page-name', 'Edit Service')

@section('content')
<div class="services-page">
    <div class="service-form-heading">
        <a href="{{ route('admin.services.index') }}" class="service-back-link"><i class="fa-solid fa-arrow-left"></i> Back to services</a>
        <div class="services-kicker">REFINE YOUR OFFERINGS</div>
        <h1>Edit <span>{{ $service->title_en }}.</span></h1>
        <p>Update your service information and presentation.</p>
    </div>

    <div class="service-form-card">
        <div class="service-form-card-heading">
            <div class="service-form-heading-icon"><i class="fa-solid fa-pen-to-square"></i></div>
            <div><h2>Update service information</h2><p>Changes will be saved to your services database.</p></div>
        </div>

        @if($errors->any())
            <div class="services-alert danger">Please review the highlighted fields and try again.</div>
        @endif

        <form method="POST" action="{{ route('admin.services.update', $service) }}">
            @csrf
            @method('PUT')
            @include('admin.services.partials.form', ['service' => $service])
        </form>
    </div>
</div>
@endsection