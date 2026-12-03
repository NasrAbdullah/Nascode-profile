@extends('admin.layouts.app')

@section('title', 'Add Social Link')
@section('page-name', 'Add Social Link')

@section('content')
<div class="social-page">
    <a href="{{ route('admin.social-links.index') }}" class="social-back">
        <i class="fa-solid fa-arrow-left"></i> Back to social links
    </a>

    <div class="social-form-heading">
        <div class="social-kicker">EXPAND YOUR DIGITAL WORLD</div>
        <h1>Add a <span>connection.</span></h1>
        <p>Create a new social platform connection for your NASCODE identity.</p>
    </div>

    @include('admin.social-links._form', [
        'action' => route('admin.social-links.store'),
        'method' => 'POST',
        'socialLink' => null,
        'buttonText' => 'Create social link'
    ])
</div>
@endsection