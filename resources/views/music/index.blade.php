@extends('layouts.app')

@section('title', 'Início - Socialfy')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="mb-4">
            <h1 class="h2">
                Músicas Populares
            </h1>
        </div>

        @if($music->count() > 0)
            <div class="row">
                @foreach($music as $song)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $song->title }}</h5>
                                <h6 class="card-subtitle mb-2 text-muted">
                                    <i class="fas fa-user"></i> {{ $song->artist }}
                                </h6>
                                
                                @if($song->album)
                                    <p class="card-text">
                                        <i class="fas fa-compact-disc"></i> 
                                        <small class="text-muted">{{ $song->album }}</small>
                                    </p>
                                @endif
                                
                                @if($song->genre)
                                    <span class="badge bg-secondary mb-2">{{ $song->genre }}</span>
                                @endif
                                
                                @if($song->release_year)
                                    <p class="card-text">
                                        <i class="fas fa-calendar"></i> 
                                        <small class="text-muted">{{ $song->release_year }}</small>
                                    </p>
                                @endif

                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @if($song->comments_avg_rating)
                                            <div class="rating-stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= round($song->comments_avg_rating))
                                                        <i class="fas fa-star"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                                <small class="text-muted ms-1">
                                                    ({{ number_format($song->comments_avg_rating, 1) }})
                                                </small>
                                            </div>
                                        @else
                                            <small class="text-muted">Sem avaliações</small>
                                        @endif
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-comments"></i> {{ $song->comments_count }} comentários
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="{{ route('music.show', $song) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i> Ver Detalhes
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Paginação -->
            <div class="d-flex justify-content-center mt-4">
                {{ $music->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-music fa-4x text-muted mb-3"></i>
                <h3 class="text-muted">Nenhuma música encontrada</h3>
                <p class="text-muted">Seja o primeiro a adicionar uma música!</p>
                @guest
                    <a href="{{ route('user.register') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Cadastrar-se
                    </a>
                @endguest
            </div>
        @endif
    </div>
</div>
@endsection
