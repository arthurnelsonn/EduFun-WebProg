@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="d-flex align-items-center mb-5">
        <div class="me-4">
            <img src="{{ asset('images/' . $writer->image) }}" 
                 class="rounded-circle shadow-sm" 
                style="width: 100px; height: 100px; object-fit: cover;" 
                alt="{{ $writer->name }}">
        </div>
        <div>
            <h4 class="fw-bold mb-1">{{ $writer->name }}</h4>
            <p class="text-muted mb-0">{{ $writer->specialty }}</p>
        </div>
    </div>

    <div class="row">
        @forelse($writer->articles as $article)
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px;">
                <div class="row g-0 align-items-center">
                    <div class="col-md-4">
                        <img src="https://via.placeholder.com/300x200" 
                             class="img-fluid rounded-start w-100" 
                             style="object-fit: cover; height: 200px;" 
                             alt="{{ $article->title }}">
                    </div>
                    
                    <div class="col-md-8">
                        <div class="card-body">
                            <h4 class="card-title fw-bold">{{ $article->title }}</h4>
                            <p class="text-muted small">
                                {{ $article->publish_date->format('d M Y') }} | by: {{ $writer->name }}
                            </p>
                            <p class="card-text text-secondary">
                                {{ Str::limit($article->content, 150) }}
                            </p>
                            <div class="text-end">
                                <a href="{{ route('article.detail', $article->slug) }}" class="btn-custom text-white px-4 py-2" style="background-color: #1a1f36; border-radius: 50px; text-decoration: none;">read more...</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <p class="text-center text-muted">Belum ada artikel yang ditulis oleh penulis ini.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection