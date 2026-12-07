@extends('layouts.error')

@section('content')
    @include('errors.partials.page', ['code' => '500', 'titleAr' => 'حدث خطأ داخلي', 'titleEn' => 'Internal Server Error', 'descriptionAr' => 'حدث خطأ غير متوقع أثناء معالجة طلبك. نعمل على معالجته.', 'descriptionEn' => 'An unexpected error occurred while processing your request.'])
@endsection