@extends('layouts.app')

@section('title', $music->title . ' - ' . $music->artist . ' - Socialfy')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Informações da Música -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h1 class="h2 mb-1">{{ $music->title }}</h1>
                        <h2 class="h4 text-muted mb-3">
                            <i class="fas fa-user"></i> {{ $music->artist }}
                        </h2>
                    </div>
                </div>

                <div class="row">
                    @if($music->album)
                        <div class="col-md-6 mb-2">
                            <strong><i class="fas fa-compact-disc"></i> Álbum:</strong>
                            <span class="text-muted">{{ $music->album }}</span>
                        </div>
                    @endif
                    
                    @if($music->genre)
                        <div class="col-md-6 mb-2">
                            <strong><i class="fas fa-tags"></i> Gênero:</strong>
                            <span class="badge bg-primary">{{ $music->genre }}</span>
                        </div>
                    @endif
                    
                    @if($music->release_year)
                        <div class="col-md-6 mb-2">
                            <strong><i class="fas fa-calendar"></i> Ano:</strong>
                            <span class="text-muted">{{ $music->release_year }}</span>
                        </div>
                    @endif
                </div>

                <!-- Estatísticas -->
                <div class="row mt-3 pt-3 border-top">
                    <div class="col-md-6 text-center">
                        <h4 class="text-primary">{{ $music->comments->count() }}</h4>
                        <small class="text-muted">Comentários</small>
                    </div>
                    <div class="col-md-6 text-center">
                        <h4 class="text-warning">
                            @if($music->averageRating() > 0)
                                {{ number_format($music->averageRating(), 1) }}
                            @else
                                -
                            @endif
                        </h4>
                        <small class="text-muted">Avaliação Média</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comentários -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-comments"></i> Comentários ({{ $music->comments->count() }})
                </h5>
            </div>
            <div class="card-body">
                @auth
                    <!-- Formulário de Comentário -->
                    <form method="POST" action="{{ route('comment.store', $music) }}" class="mb-4">
                        @csrf
                        <div class="mb-3">
                            <label for="content" class="form-label">Seu Comentário</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" 
                                      name="content" 
                                      rows="3" 
                                      placeholder="Compartilhe sua opinião sobre esta música..." 
                                      required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="rating" class="form-label">Avaliação</label>
                            <select class="form-select @error('rating') is-invalid @enderror" 
                                    id="rating" 
                                    name="rating" 
                                    required>
                                <option value="">Selecione uma nota</option>
                                <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>1 ⭐ - Muito ruim</option>
                                <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>2 ⭐⭐ - Ruim</option>
                                <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>3 ⭐⭐⭐ - Regular</option>
                                <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>4 ⭐⭐⭐⭐ - Bom</option>
                                <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>5 ⭐⭐⭐⭐⭐ - Excelente</option>
                            </select>
                            @error('rating')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Enviar Comentário
                        </button>
                    </form>
                    <hr>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <a href="{{ route('login') }}" class="text-decoration-none">Faça login</a> 
                        para comentar e avaliar esta música.
                    </div>
                @endauth

                <!-- Lista de Comentários -->
                @if($music->comments->count() > 0)
                    @foreach($music->comments as $comment)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <strong>{{ $comment->user->name }}</strong>
                                        <div class="rating-stars ms-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $comment->rating)
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <small class="text-muted ms-2">{{ $comment->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0">{{ $comment->content }}</p>
                                </div>
                                
                                @auth
                                    @if($comment->user_id === Auth::id())
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="{{ route('comment.edit', $comment) }}">
                                                    <i class="fas fa-edit"></i> Editar
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form method="POST" action="{{ route('comment.destroy', $comment) }}" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger" 
                                                                onclick="return confirm('Tem certeza que deseja remover este comentário?')">
                                                            <i class="fas fa-trash"></i> Remover
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhum comentário ainda</h5>
                        <p class="text-muted">Seja o primeiro a comentar sobre esta música!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
