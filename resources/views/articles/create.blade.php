@extends('layouts.app')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8"> <div class="d-flex align-items-center mb-4">
                <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary rounded-circle me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                    <i class="bi bi-arrow-left fs-4"></i>
                </a>
                <h1 class="fw-bold mb-0 text-dark">Créer un nouvel article</h1>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('articles.store') }}" method="POST">
                        @csrf 

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Titre de l'article</label>
                            <input type="text" name="titre" 
                                   class="form-control form-control-lg rounded-3 @error('titre') is-invalid @enderror" 
                                   placeholder="Entrez un titre captivant..."
                                   value="{{ old('titre') }}">
                            @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Contenu</label>
                            <textarea name="contenu" rows="12" 
                                      class="form-control rounded-3 @error('contenu') is-invalid @enderror" 
                                      placeholder="Partagez vos idées ici...">{{ old('contenu') }}</textarea>
                            @error('contenu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="d-flex justify-content-end align-items-center gap-3">
                            <a href="{{ route('articles.index') }}" class="text-decoration-none text-muted fw-bold">Annuler</a>
                            <button type="submit" class="btn btn-success btn-lg px-5 rounded-pill shadow fw-bold hover-lift">
                                <i class="bi bi-send me-1"></i> Publier l'article
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus { 
        border-color: #198754; 
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.1); 
    }
    .hover-lift:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important; 
    }
</style>
@endsection