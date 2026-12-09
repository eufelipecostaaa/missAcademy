@extends('templates.middleware', ['titulo' => 'Informações do Post'])

@section('titulo')
    Post - Detalhes
@endsection

@section('conteudo')
    <div class="container mt-5">
        <div class="post-details-card shadow-lg rounded p-4 bg-white">
            <!-- Layout do vídeo -->
            @if ($post->youtube_url)
                <div class="mb-4 video-container rounded overflow-hidden">
                    <iframe width="100%" height="500"
                        src="https://www.youtube.com/embed/{{ basename($post->youtube_url) }}" frameborder="0"
                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                    </iframe>
                </div>
            @endif

            <!-- Exibindo título e conteúdo do post -->
            <h2 class="mt-3 text-dark font-weight-bold">{{ $post->titulo }}</h2>
            <p class="text-muted">
                Publicado por: <strong class="text-primary">{{ $post->user->name }}</strong>
            </p>

            <!-- Exibindo a categoria do post -->
            <p class="text-muted">
                Categoria: <strong class="text-success">{{ $post->categoria->nome ?? 'Sem Categoria' }}</strong>
            </p>

            <div class="post-content mb-4">
                <p class="text-justify">{{ $post->conteudo }}</p>
            </div>

            <!-- Exibindo as curtidas -->
            <div class="mt-4 d-flex align-items-center">
                <p class="mr-3 text-muted">{{ $post->likes->count() }} Curtidas</p>
                <!-- Verifique se o usuário já curtiu o post -->
                @if ($post->likes->where('user_id', auth()->id())->isEmpty())
                    <form method="POST" action="{{ route('like.store', $post->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger heart-button shadow-sm rounded-circle">
                            <i class="far fa-heart"></i> <!-- Coração com borda -->
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('like.destroy', $post->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger heart-button shadow-sm rounded-circle">
                            <i class="fas fa-heart filled-heart"></i> <!-- Coração preenchido -->
                        </button>
                    </form>
                @endif
            </div>

            <!-- Exibindo os comentários -->
            <div class="mt-5">
                <h3 class="font-weight-bold">Comentários:</h3>
                @foreach ($post->comments as $comment)
                    <div class="p-3 mb-4 rounded shadow-sm bg-light comment-box">
                        <strong class="text-primary">{{ $comment->user->name }}:</strong>
                        <p class="text-muted">{{ $comment->content }}</p>

                        <!-- Verifique se o comentário pertence ao usuário autenticado -->
                        @if ($comment->user_id == auth()->id())
                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                                style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                            </form>
                        @endif
                    </div>
                @endforeach

                <!-- Formulário para adicionar um comentário -->
                <form method="POST" action="{{ route('comments.store', $post->id) }}">
                    @csrf
                    <div class="form-group">
                        <textarea name="content" class="form-control" rows="3" placeholder="Deixe seu comentário..." required></textarea>
                    </div>
                    <button type="submit" class="mt-3 shadow-sm btn btn-outline-primary hover-shadow-lg">Comentar</button>
                </form>
            </div>

            <!-- Link para voltar à lista de posts -->
            <div class="mt-5 row">
                <div class="col-12">
                    <a href="{{ route('posts.index') }}" class="shadow-sm btn btn-outline-primary hover-shadow-lg">Voltar para
                        a lista de posts</a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .post-details-card {
            background-color: #f9f9f9;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .post-content p {
            font-size: 1rem;
            line-height: 1.5;
            color: #333;
        }

        .heart-button i {
            font-size: 1.5rem;
        }

        .comment-box {
            background-color: #e9ecef;
        }

        .comment-box p {
            font-size: 0.95rem;
            color: #555;
        }

        .btn-outline-danger {
            border-color: #e74c3c;
            color: #e74c3c;
            transition: background-color 0.3s, color 0.3s;
        }

        .btn-outline-danger:hover {
            background-color: #e74c3c;
            color: #fff;
        }

        .btn-outline-primary {
            border-color: #3498db;
            color: #3498db;
            transition: background-color 0.3s, color 0.3s;
        }

        .btn-outline-primary:hover {
            background-color: #3498db;
            color: #fff;
        }

        .rounded-circle {
            border-radius: 50% !important;
        }

        .shadow-sm {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .hover-shadow-lg:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
    </style>
@endsection
