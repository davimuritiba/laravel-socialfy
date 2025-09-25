@extends('layouts.app')

@section('title', 'Editar Comentário - Socialfy')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">
                    <i class="fas fa-edit"></i> Editar Comentário
                </h4>
            </div>
            <div class="card-body p-4">
                <!-- Informações da Música -->
                <div class="alert alert-light mb-4">
                    <h6 class="mb-1">
                        <i class="fas fa-music"></i> {{ $comment->music->title }}
                    </h6>
                    <p class="mb-0 text-muted">
                        <i class="fas fa-user"></i> {{ $comment->music->artist }}
                    </p>
                </div>

                <form method="POST" action="{{ route('comment.update', $comment) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">
                            <i class="fas fa-comment"></i> Seu Comentário *
                        </label>
                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                  id="content" 
                                  name="content" 
                                  rows="4" 
                                  placeholder="Compartilhe sua opinião sobre esta música..." 
                                  required 
                                  autofocus>{{ old('content', $comment->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Máximo 1000 caracteres</div>
                    </div>

                    <div class="mb-4">
                        <label for="rating" class="form-label">
                            <i class="fas fa-star"></i> Sua Avaliação *
                        </label>
                        <select class="form-select @error('rating') is-invalid @enderror" 
                                id="rating" 
                                name="rating" 
                                required>
                            <option value="">Selecione uma nota</option>
                            <option value="1" {{ old('rating', $comment->rating) == '1' ? 'selected' : '' }}>
                                1 ⭐ - Muito ruim
                            </option>
                            <option value="2" {{ old('rating', $comment->rating) == '2' ? 'selected' : '' }}>
                                2 ⭐⭐ - Ruim
                            </option>
                            <option value="3" {{ old('rating', $comment->rating) == '3' ? 'selected' : '' }}>
                                3 ⭐⭐⭐ - Regular
                            </option>
                            <option value="4" {{ old('rating', $comment->rating) == '4' ? 'selected' : '' }}>
                                4 ⭐⭐⭐⭐ - Bom
                            </option>
                            <option value="5" {{ old('rating', $comment->rating) == '5' ? 'selected' : '' }}>
                                5 ⭐⭐⭐⭐⭐ - Excelente
                            </option>
                        </select>
                        @error('rating')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('music.show', $comment->music) }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-save"></i> Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
