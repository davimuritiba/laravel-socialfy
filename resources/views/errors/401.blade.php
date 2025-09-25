@extends('layouts.app')

@section('title', 'Acesso Negado - Socialfy')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">
                    <i class="fas fa-lock"></i> Acesso Negado
                </h4>
            </div>
            <div class="card-body p-5 text-center">
                <div class="mb-4">
                    <i class="fas fa-user-lock fa-5x text-danger mb-3"></i>
                    <h2 class="text-danger">Acesso Restrito</h2>
                    <p class="text-muted">
                        Você precisa estar logado para acessar esta página.
                    </p>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Para continuar:</strong>
                    <ul class="list-unstyled mt-2 mb-0">
                        <li>• Faça login com sua conta existente</li>
                        <li>• Ou crie uma nova conta</li>
                    </ul>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    <a href="{{ route('login') }}" class="btn btn-primary me-md-2">
                        <i class="fas fa-sign-in-alt"></i> Fazer Login
                    </a>
                    <a href="{{ route('user.register') }}" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus"></i> Criar Conta
                    </a>
                </div>

                <div class="mt-4">
                    <a href="{{ route('music.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Voltar ao Início
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
