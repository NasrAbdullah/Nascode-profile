@extends('layouts.error')

@section('content')
    @include('errors.partials.page', ['code' => '404', 'titleAr' => 'الصفحة غير موجودة', 'titleEn' => 'Page Not Found', 'descriptionAr' => 'الصفحة التي تبحث عنها غير موجودة أو ربما تم نقلها.', 'descriptionEn' => 'The page you are looking for could not be found or may have been moved.'])
@endsection
