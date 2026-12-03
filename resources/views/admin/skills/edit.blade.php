@extends('admin.layouts.app')

@section('title', 'Edit Skill')
@section('page-name', 'Edit Skill')

@section('content')
<div class="skills-page">
    <div class="skills-form-heading">
        <a href="{{ route('admin.skills.index') }}" class="skills-back-link"><i class="fa-solid fa-arrow-left"></i> Back to skills</a>
        <div class="skills-section-kicker">REFINE YOUR EXPERTISE</div>
        <h1>Edit <span>{{ $skill->name_en }}.</span></h1>
        <p>Update the skill details and proficiency level.</p>
    </div>

    <div class="skill-form-card">
        <div class="skill-form-card-heading">
            <div class="skill-form-heading-icon"><i class="fa-solid fa-pen"></i></div>
            <div><h2>Update skill information</h2><p>Make your changes below.</p></div>
        </div>

        @if($errors->any())
            <div class="skills-alert skills-validation-alert">Please review the highlighted fields and try again.</div>
        @endif

        <form method="POST" action="{{ route('admin.skills.update', $skill) }}">
            @csrf
            @method('PUT')
            @include('admin.skills.partials.form', ['skill' => $skill])
        </form>
    </div>
</div>
@endsection