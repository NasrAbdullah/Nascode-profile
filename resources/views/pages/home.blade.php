
@extends('layouts.public')

@section('title', 'NASCODE | Digital Solutions & Software Development')

@section('description', 'NASCODE - Web development, software systems and digital solutions.')

@section('content')

    {{-- ==========================================
         02. HERO SECTION
    =========================================== --}}
    @include('pages.sections.hero')

    {{-- ==========================================
         02. ABOUT SECTION
    =========================================== --}}
    @include('pages.sections.about')


    {{-- ==========================================
         03. SERVICES SECTION
    =========================================== --}}
    @include('pages.sections.services')


    {{-- ==========================================
         04. PROJECTS SECTION
    =========================================== --}}
    @include('pages.sections.projects')


    {{-- ==========================================
         05. SKILLS PREVIEW SECTION
    =========================================== --}}
    @include('pages.sections.skills')


    {{-- ==========================================
         06. CONTACT SECTION
    =========================================== --}}
    {{-- @include('pages.sections.contact') --}}

@endsection
