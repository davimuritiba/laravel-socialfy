@extends('layouts.app')

@section('title', $user->name . ' - Perfil - Socialfy')

@section('content')
<div class="row">
    <div class="col-lg-4">
        <!-- Perfil do Usuário -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-user-circle fa-5x text-primary"></i>
                </div>
                <h3 class="card-title">{{ $user->name }}</h3>
                <p class="text-muted">
                    <i class="fas fa-envelope"></i> {{ $user->email }}
                </p>
                <p class="text-muted">
                    <i class="fas fa-calendar"></i> 
                    Membro desde {{ $user->created_at->format('d/m/Y') }}
                </p>
                
                @auth
                    @if($user->id === Auth::id())
                        <a href="{{ route('user.edit') }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit"></i> Editar Perfil
                        </a>
                    @endif
                @endauth
            </div>
        </div>

        <!-- Estatísticas -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar"></i> Estatísticas
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <h4 class="text-primary">{{ $user->comments->count() }}</h4>
                    <small class="text-muted">Comentários</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Comentários do Usuário -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-comments"></i> 
                    Comentários de {{ $user->name }} ({{ $user->comments->count() }})
                </h5>
            </div>
            <div class="card-body">
                @if($user->comments->count() > 0)
                    @foreach($user->comments as $comment)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <h6 class="mb-0">
                                            <a href="{{ route('music.show', $comment->music) }}" class="text-decoration-none">
                                                <i class="fas fa-music"></i> {{ $comment->music->title }}
                                            </a>
                                        </h6>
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
                                    <p class="mb-1">
                                        <small class="text-muted">
                                            <i class="fas fa-user"></i> {{ $comment->music->artist }}
                                        </small>
                                    </p>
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
                        <p class="text-muted">
                            @if($user->id === Auth::id())
                                Você ainda não comentou sobre nenhuma música.
                            @else
                                {{ $user->name }} ainda não comentou sobre nenhuma música.
                            @endif
                        </p>
                        @auth
                            @if($user->id === Auth::id())
                                <a href="{{ route('music.index') }}" class="btn btn-primary">
                                    <i class="fas fa-music"></i> Explorar Músicas
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
