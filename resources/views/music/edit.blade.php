@extends('layouts.app')

@section('title', 'Editar Música - Socialfy')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="fas fa-edit"></i> Editar Música
                </h4>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('music.update', $music) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">
                            <i class="fas fa-music"></i> Título da Música *
                        </label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               value="{{ old('title', $music->title) }}" 
                               required 
                               autofocus>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="artist" class="form-label">
                            <i class="fas fa-user"></i> Artista/Banda *
                        </label>
                        <input type="text" 
                               class="form-control @error('artist') is-invalid @enderror" 
                               id="artist" 
                               name="artist" 
                               value="{{ old('artist', $music->artist) }}" 
                               required>
                        @error('artist')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="album" class="form-label">
                            <i class="fas fa-compact-disc"></i> Álbum
                        </label>
                        <input type="text" 
                               class="form-control @error('album') is-invalid @enderror" 
                               id="album" 
                               name="album" 
                               value="{{ old('album', $music->album) }}">
                        @error('album')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Opcional</div>
                    </div>

                    <div class="mb-3">
                        <label for="genre" class="form-label">
                            <i class="fas fa-tags"></i> Gênero Musical
                        </label>
                        <select class="form-select @error('genre') is-invalid @enderror" 
                                id="genre" 
                                name="genre">
                            <option value="">Selecione um gênero</option>
                            <option value="Rock" {{ old('genre', $music->genre) == 'Rock' ? 'selected' : '' }}>Rock</option>
                            <option value="Pop" {{ old('genre', $music->genre) == 'Pop' ? 'selected' : '' }}>Pop</option>
                            <option value="Hip Hop" {{ old('genre', $music->genre) == 'Hip Hop' ? 'selected' : '' }}>Hip Hop</option>
                            <option value="R&B" {{ old('genre', $music->genre) == 'R&B' ? 'selected' : '' }}>R&B</option>
                            <option value="Country" {{ old('genre', $music->genre) == 'Country' ? 'selected' : '' }}>Country</option>
                            <option value="Jazz" {{ old('genre', $music->genre) == 'Jazz' ? 'selected' : '' }}>Jazz</option>
                            <option value="Classical" {{ old('genre', $music->genre) == 'Classical' ? 'selected' : '' }}>Classical</option>
                            <option value="Electronic" {{ old('genre', $music->genre) == 'Electronic' ? 'selected' : '' }}>Electronic</option>
                            <option value="Folk" {{ old('genre', $music->genre) == 'Folk' ? 'selected' : '' }}>Folk</option>
                            <option value="Reggae" {{ old('genre', $music->genre) == 'Reggae' ? 'selected' : '' }}>Reggae</option>
                            <option value="Blues" {{ old('genre', $music->genre) == 'Blues' ? 'selected' : '' }}>Blues</option>
                            <option value="Funk" {{ old('genre', $music->genre) == 'Funk' ? 'selected' : '' }}>Funk</option>
                            <option value="Soul" {{ old('genre', $music->genre) == 'Soul' ? 'selected' : '' }}>Soul</option>
                            <option value="Metal" {{ old('genre', $music->genre) == 'Metal' ? 'selected' : '' }}>Metal</option>
                            <option value="Punk" {{ old('genre', $music->genre) == 'Punk' ? 'selected' : '' }}>Punk</option>
                            <option value="Indie" {{ old('genre', $music->genre) == 'Indie' ? 'selected' : '' }}>Indie</option>
                            <option value="Outro" {{ old('genre', $music->genre) == 'Outro' ? 'selected' : '' }}>Outro</option>
                        </select>
                        @error('genre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Opcional</div>
                    </div>

                    <div class="mb-4">
                        <label for="release_year" class="form-label">
                            <i class="fas fa-calendar"></i> Ano de Lançamento
                        </label>
                        <input type="number" 
                               class="form-control @error('release_year') is-invalid @enderror" 
                               id="release_year" 
                               name="release_year" 
                               value="{{ old('release_year', $music->release_year) }}" 
                               min="1900" 
                               max="{{ date('Y') }}">
                        @error('release_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Opcional - Entre 1900 e {{ date('Y') }}</div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('music.show', $music) }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
