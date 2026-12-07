@extends('layouts.error')

@section('content')
    @include('errors.partials.page', ['code' => '403', 'titleAr' => 'الوصول مرفوض', 'titleEn' => 'Access Forbidden', 'descriptionAr' => 'لا تملك الصلاحية اللازمة للوصول إلى هذه الصفحة.', 'descriptionEn' => "You don't have permission to access this page."])
@endsection