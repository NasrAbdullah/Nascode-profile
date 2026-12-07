@extends('layouts.error')

@section('content')
    @include('errors.partials.page', ['code' => '419', 'titleAr' => 'انتهت صلاحية الجلسة', 'titleEn' => 'Page Expired', 'descriptionAr' => 'انتهت صلاحية جلستك. أعد تحميل الصفحة وحاول مرة أخرى.', 'descriptionEn' => 'Your session has expired. Reload the page and try again.'])
@endsection