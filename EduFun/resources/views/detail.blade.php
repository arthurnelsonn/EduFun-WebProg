@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="fw-bold">{{ $article->title }}</h1>
        <p class="text-muted small">{{ $article->publish_date->format('d M Y') }} | by: {{ $article->writer->name }}</p>
    </div>
    
    <img src="{{ asset('images/' . $article->image) }}" class="img-fluid w-100 rounded mb-4 shadow-sm" style="height: 400px; object-fit: cover;" alt="{{ $article->title }}">
    
    <div class="article-content lh-lg text-justify">
        <p>{{ $article->content }}</p>
    </div>
</div>
@endsection