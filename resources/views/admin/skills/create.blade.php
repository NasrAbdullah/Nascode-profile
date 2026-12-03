@extends('admin.layouts.app')

@section('title', 'Add Skill')
@section('page-name', 'Add Skill')

@section('content')
<div class="skills-page">
    <div class="skills-form-heading">
        <a href="{{ route('admin.skills.index') }}" class="skills-back-link"><i class="fa-solid fa-arrow-left"></i> Back to skills</a>
        <div class="skills-section-kicker">EXPAND YOUR EXPERTISE</div>
        <h1>Add a new <span>skill.</span></h1>
        <p>Document a new ability and add it to your professional identity.</p>
    </div>

    <div class="skill-form-card">
        <div class="skill-form-card-heading">
            <div class="skill-form-heading-icon"><i class="fa-solid fa-code"></i></div>
            <div><h2>Skill information</h2><p>Complete the details below.</p></div>
        </div>

        @if($errors->any())
            <div class="skills-alert skills-validation-alert">Please review the highlighted fields and try again.</div>
        @endif

        <form method="POST" action="{{ route('admin.skills.store') }}">
            @csrf
            @include('admin.skills.partials.form')
        </form>
    </div>
</div>
@endsection