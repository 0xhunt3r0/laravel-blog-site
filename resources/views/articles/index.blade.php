@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-0">Découvrir les articles</h1>
            <p class="text-muted">Inspirations et partages de la communauté.</p>
        </div>
        <a href="{{ route('articles.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
            + Nouvel article
        </a>
    </div>

    <div class="row g-4">
        @foreach($articles as $article)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-hover">
                    
                    <div class="position-relative">
                        @if($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" style="height: 220px; object-fit: cover;" alt="{{ $article->titre }}">
                        @else
                            <img src="https://picsum.photos/seed/{{ $article->id }}/600/400" class="card-img-top" style="height: 220px; object-fit: cover;" alt="Image par défaut">
                        @endif
                        
                        <span class="badge bg-white text-dark position-absolute bottom-0 start-0 m-3 shadow-sm rounded-pill">
                            <i class="bi bi-person-fill me-1"></i> {{ $article->user->name }}
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <h4 class="card-title fw-bold mb-2 text-truncate">{{ $article->titre }}</h4>
                        <p class="card-text text-muted">
                            {{ Str::limit($article->contenu, 90) }}
                        </p>
                    </div>

                    <div class="card-footer bg-white border-0 p-4 pt-0 d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            {{ $article->created_at->format('d M, Y') }}
                        </small>
                        <a href="{{ route('articles.show', $article) }}" class="btn btn-primary rounded-pill px-4">
                            Lire l'article
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    .card-hover { transition: all 0.3s ease; }
    .card-hover:hover { 
        transform: translateY(-8px); 
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; 
    }
    .card-img-top { transition: transform 0.5s ease; }
    .card-hover:hover .card-img-top { transform: scale(1.05); }
</style>
@endsection