@extends('admin.layouts.app')

@section('title', 'Create Project')
@section('page-name', 'New Project')

@section('content')
@include('admin.projects.partials.form', [
    'formTitle' => 'Create a new project',
    'formDescription' => 'Add your project details in both Arabic and English.',
    'formAction' => route('admin.projects.store'),
    'formMethod' => 'POST',
    'submitLabel' => 'Create project'
])
@endsection
