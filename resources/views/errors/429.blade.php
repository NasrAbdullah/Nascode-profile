@extends('layouts.error')

@section('content')
    @include('errors.partials.page', ['code' => '429', 'titleAr' => 'طلبات كثيرة جداً', 'titleEn' => 'Too Many Requests', 'descriptionAr' => 'أرسلت طلبات كثيرة خلال وقت قصير. يرجى المحاولة بعد قليل.', 'descriptionEn' => 'Too many requests were sent in a short time. Please try again shortly.'])
@endsection