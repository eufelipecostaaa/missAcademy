@extends('templates.middleware', ['titulo' => 'Posts', 'rota' => 'posts.create'])

@section('titulo')
    Posts
@endsection

@section('conteudo')
<style>
    /* Estilos para o container de posts */
    .post-card-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        padding: 20px;
    }

    /* Estilos para os cards de posts */
    .post-card {
        background-color: #ffffff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /* Efeito de hover nos cards */
    .post-card:hover {
        transform: translateY(-10px);
        box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
    }

    /* Títulos dos posts */
    .post-card h3 {
        font-size: 18px;
        font-weight: bold;
        color: #d63384;
        margin-bottom: 10px;
    }

    /* Descrição dos posts */
    .post-card p {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 20px;
    }

    /* Botão "Detalhar" estilizado */
    .btn-detail {
        display: block;
        margin-top: 10px;
        background-color: #d63384;
        color: #ffffff;
        padding: 8px 16px;
        text-align: center;
        border-radius: 4px;
        text-decoration: none;
        transition: background-color 0.3s ease;
        cursor: pointer;
    }

    .btn-detail:hover {
        background-color: #b21b6f;
    }

    /* Botão "Editar" */
    .btn-warning {
        background-color: #ffc107;
        color: #ffffff;
        padding: 8px 16px;
        text-align: center;
        border-radius: 4px;
        text-decoration: none;
        transition: background-color 0.3s ease;
        cursor: pointer;
    }

    .btn-warning:hover {
        background-color: #e0a800;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .post-card-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="post-card-container">
    @foreach ($posts as $post)
        <div class="post-card">
            <h3>{{ $post->titulo }}</h3>
            <p>{{ $post->conteudo }}</p>

            <!-- Verifica se o post pertence ao mentor autenticado para permitir edição -->
            @if ($post->user_id == auth()->user()->id)
                <a href="{{ route('posts.edit', $post->id) }}" class="btn-warning">Editar</a>
            @endif

            <!-- Botão de "Detalhar" que leva para a tela de detalhes -->
            @if (UserPermissions::isAuthorized('posts.show'))
                <a href="{{ route('posts.show', $post->id) }}" class="btn-detail">
                    Detalhar
                </a>
            @endif
        </div>
    @endforeach
</div>
@endsection


