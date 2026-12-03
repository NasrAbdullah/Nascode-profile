@extends('admin.layouts.app')

@section('title', 'Edit Project')
@section('page-name', 'Edit Project')

@section('content')
@include('admin.projects.partials.form', [
    'formTitle' => 'Edit project',
    'formDescription' => 'Update the information and presentation of your project.',
    'formAction' => route('admin.projects.update', $project),
    'formMethod' => 'PUT',
    'submitLabel' => 'Save changes'
])
@endsection
