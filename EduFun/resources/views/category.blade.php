@extends('layouts.app')

@section('content')
<h2 class="mb-4 fw-bold text-dark">{{ $category->name }}</h2>

<div class="row">
    @foreach($articles as $article)
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm p-3" style="border-radius: 15px;">
            <div class="row g-0 align-items-center">
                <div class="col-md-4">
                    <img src="{{ asset('images/' . $article->image) }}" class="img-fluid rounded-start w-100 h-100 object-fit-cover" style="height: 200px;"alt="{{ $article->title }}">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h4 class="card-title fw-bold">{{ $article->title }}</h4>
                        <p class="text-muted small">
                            {{ $article->publish_date->format('d M Y') }} | by: {{ $article->writer->name }}
                        </p>
                        <p class="card-text">{{ Str::limit($article->content, 100) }}</p>
                        <div class="text-end">
                            <a href="{{ route('article.detail', $article->slug) }}" class="btn-custom">read more...</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection