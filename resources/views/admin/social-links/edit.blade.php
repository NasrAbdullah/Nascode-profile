@extends('admin.layouts.app')

@section('title', 'Edit Social Link')
@section('page-name', 'Edit Social Link')

@section('content')
<div class="social-page">
    <a href="{{ route('admin.social-links.index') }}" class="social-back">
        <i class="fa-solid fa-arrow-left"></i> Back to social links
    </a>

    <div class="social-form-heading">
        <div class="social-kicker">REFINE YOUR DIGITAL IDENTITY</div>
        <h1>Edit <span>connection.</span></h1>
        <p>Update your platform information and connection settings.</p>
    </div>

    @include('admin.social-links._form', [
        'action' => route('admin.social-links.update', $socialLink),
        'method' => 'PUT',
        'socialLink' => $socialLink,
        'buttonText' => 'Save changes'
    ])
</div>
@endsection