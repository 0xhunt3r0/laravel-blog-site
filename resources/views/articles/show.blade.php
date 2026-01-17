@extends('layouts.app')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            
             <div class="col-lg-8"> <div class="d-flex align-items-center mb-4">
                <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary rounded-circle me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                    <i class="bi bi-arrow-left fs-4"></i>
                </a>
                <h1 class="fw-bold mb-0 text-dark">Retour aux articles</h1>
            </div>

            <article class="card border-0 shadow-lg rounded-4 overflow-hidden mb-5">
                <div class="position-relative">
                    @if($article->image)
                        {{-- Si une ancienne image existe encore en base de données --}}
                        <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid w-100" style="max-height: 400px; object-fit: cover;">
                    @else
                        {{-- Image par défaut dynamique basée sur le titre pour varier un peu --}}
                        <img src="https://picsum.photos/seed/{{ $article->id }}/1200/500" class="img-fluid w-100" style="max-height: 400px; object-fit: cover;" alt="Default Cover">
                        
                        {{-- Overlay décoratif pour donner un aspect premium --}}
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(transparent, rgba(0,0,0,0.2));"></div>
                    @endif
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="d-flex align-items-center mb-4">
                        <span class="badge bg-primary rounded-pill px-3 py-2 me-3">
                            <i class="bi bi-person-fill me-1"></i> {{ $article->user->name }}
                        </span>
                        <span class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i> Publié le {{ $article->created_at->format('d M Y') }}
                        </span>
                    </div>

                    <h1 class="display-4 fw-bold mb-4 text-dark">{{ $article->titre }}</h1>

                    <div class="article-content lh-lg fs-5 text-secondary mb-5">
                        {!! nl2br(e($article->contenu)) !!}
                    </div>

                    @if(Auth::id() == $article->user_id)
                        <hr class="my-4 opacity-25">
                        <div class="d-flex gap-2">
                            <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning rounded-pill px-4 fw-bold">Modifier</a>
                            <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Supprimer cet article ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger rounded-pill px-4">Supprimer</button>
                            </form>
                        </div>
                    @endif
                </div>
            </article>

            <section class="comments-section">
                <h3 class="fw-bold mb-4"><i class="bi bi-chat-dots me-2"></i>Commentaires</h3>

                <div class="mb-5">
                    @forelse($article->comments as $comment)
                        <div class="card border-0 shadow-sm rounded-4 mb-3 bg-light bg-opacity-50">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold mb-0 text-primary">{{ $comment->user->name }}</h6>
                                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-0 text-secondary">{{ $comment->contenu }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 bg-light rounded-4 border-dashed">
                            <p class="text-muted mb-0">Soyez le premier à laisser un commentaire !</p>
                        </div>
                    @endforelse
                </div>

                @auth
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Laissez un commentaire</h5>
                        <form action="{{ route('comments.store', $article) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <textarea name="contenu" rows="4" class="form-control rounded-3 border-light bg-light" placeholder="Votre message..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                                <i class="bi bi-send me-2"></i>Envoyer
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <div class="alert alert-info rounded-4 border-0 shadow-sm text-center">
                    Veuillez vous <a href="{{ route('login') }}" class="fw-bold">connecter</a> pour commenter.
                </div>
                @endauth
            </section>

        </div>
    </div>
</div>

<style>
    .article-content {
        white-space: pre-line;
        text-align: justify;
    }
    .border-dashed {
        border: 2px dashed #dee2e6 !important;
    }
    .shadow-inner {
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
    }
</style>
@endsection