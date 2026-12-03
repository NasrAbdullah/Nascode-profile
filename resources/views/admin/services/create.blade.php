@extends('admin.layouts.app')

@section('title', 'New Service')
@section('page-name', 'New Service')

@section('content')
<div class="services-page">
    <div class="service-form-heading">
        <a href="{{ route('admin.services.index') }}" class="service-back-link"><i class="fa-solid fa-arrow-left"></i> Back to services</a>
        <div class="services-kicker">EXPAND YOUR OFFERINGS</div>
        <h1>Create a new <span>service.</span></h1>
        <p>Present your skills as meaningful services with clear descriptions.</p>
    </div>

    <div class="service-form-card">
        <div class="service-form-card-heading">
            <div class="service-form-heading-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
            <div><h2>Service information</h2><p>Fill in the details in both languages.</p></div>
        </div>

        @if($errors->any())
            <div class="services-alert danger">Please review the highlighted fields and try again.</div>
        @endif

        <form method="POST" action="{{ route('admin.services.store') }}">
            @csrf
            @include('admin.services.partials.form')
        </form>
    </div>
</div>
@endsection