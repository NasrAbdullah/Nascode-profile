@extends('layouts.error')

@section('content')
    @include('errors.partials.page', ['code' => '503', 'titleAr' => 'الخدمة غير متاحة مؤقتاً', 'titleEn' => 'Service Unavailable', 'descriptionAr' => 'الخدمة غير متاحة في الوقت الحالي. يرجى المحاولة لاحقاً.', 'descriptionEn' => 'The service is temporarily unavailable. Please try again later.'])
@endsection