@extends('layouts.app')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8"> <div class="d-flex align-items-center mb-4">
                <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary rounded-circle me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                    <i class="bi bi-arrow-left fs-4"></i>
                </a>
                <h1 class="fw-bold mb-0 text-dark">Modifier l'article</h1>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('articles.update', $article) }}" method="POST">
                        @csrf 
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Titre de l'article</label>
                            <input type="text" name="titre" 
                                   class="form-control form-control-lg rounded-3 @error('titre') is-invalid @enderror" 
                                   placeholder="Ex: Les secrets de Laravel..."
                                   value="{{ old('titre', $article->titre) }}">
                            @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Contenu du Blog</label>
                            <textarea name="contenu" rows="12" 
                                      class="form-control rounded-3 @error('contenu') is-invalid @enderror" 
                                      placeholder="Écrivez ici...">{{ old('contenu', $article->contenu) }}</textarea>
                            @error('contenu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="d-flex justify-content-end align-items-center gap-3">
                            <a href="{{ route('articles.index') }}" class="text-decoration-none text-muted fw-bold">Annuler</a>
                            <button type="submit" class="btn btn-warning btn-lg px-5 rounded-pill shadow fw-bold text-dark hover-lift">
                                Mettre à jour l'article
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styles pour maintenir l'aspect professionnel et interactif */
    .form-control:focus { 
        border-color: #ffc107; 
        box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.1); 
    }
    .hover-lift {
        transition: all 0.2s ease;
    }
    .hover-lift:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important; 
    }
</style>
@endsection