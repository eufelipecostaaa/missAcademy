@extends('templates.middleware', ['titulo' => "Meu Perfil", 'rota' => "posts.create"])

@section('titulo') Meu Perfil @endsection

@section('conteudo')
<div class="profile-container">
    <div class="profile-header">
        <div class="profile-pic">
            <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('images/default-profile.png') }}" alt="Foto de perfil">
        </div>
        <div class="profile-info">
            <h1>{{ Auth::user()->name }}</h1>
            <p class="bio">{{ Auth::user()->biography ?? 'Ainda não adicionou uma biografia.' }}</p>
            <a href="{{ route('profile.edit') }}" class="px-6 py-3 text-white transition duration-300 bg-blue-600 rounded-full edit-btn hover:bg-blue-700">Editar Perfil</a>
        </div>
    </div>

    <div class="posts-section">
        @if(Auth::user()->type_id == 2)
        <h2 class="section-title">Meus Posts</h2>

        @if($posts->isEmpty())
            <p class="no-posts-message">Você ainda não tem posts. Crie seu primeiro post!</p>
        @else
            @foreach($posts as $post)
                <div class="post-card">
                    <h3>{{ $post->titulo }}</h3>
                    <p>{{ $post->conteudo }}</p>

                    @if($post->user_id == auth()->user()->id)
                        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">Editar</a>
                    @endif

                    @if(UserPermissions::isAuthorized('posts.destroy'))
                        <button type="submit" form="form_{{$post->id}}" class="btn btn-danger">Excluir</button>
                    @endif

                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" id="form_{{$post->id}}">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @endforeach
        @endif
        @endif

        <!-- Se o usuário for do tipo '2', exibe também os posts curtidos -->
        @if(Auth::user()->type_id == 2)
    <h2 class="section-title">Posts Curtidos</h2>
    @if($likedPosts->isEmpty())
        <p class="no-posts-message">Você ainda não curtiu nenhum post.</p>
    @else
        @foreach($likedPosts as $likedPost)
            <a href="{{ route('posts.show', $likedPost->id) }}" class="post-card-link">
                <div class="post-card">
                    <h3>{{ $likedPost->titulo }}</h3>
                    <p>{{ $likedPost->conteudo }}</p>
                </div>
            </a>
        @endforeach
    @endif
@endif

<!-- Se o usuário for do tipo '1', exibe apenas os posts curtidos -->
@if(Auth::user()->type_id == 1)
    <h2 class="section-title">Posts Curtidos</h2>
    @if($likedPosts->isEmpty())
        <p class="no-posts-message">Você ainda não curtiu nenhum post.</p>
    @else
        @foreach($likedPosts as $likedPost)
            <a href="{{ route('posts.show', $likedPost->id) }}" class="post-card-link">
                <div class="post-card">
                    <h3>{{ $likedPost->titulo }}</h3>
                    <p>{{ $likedPost->conteudo }}</p>
                </div>
            </a>
        @endforeach
    @endif
@endif


    </div>
</div>

<style>
.post-card-link {
    display: block;
    text-decoration: none;
    color: inherit;
}

.post-card-link:hover .post-card {
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
}

.no-posts-message {
        font-size: 16px;
        color: #555;
        margin-top: 15px;
    }

    .profile-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }

    .profile-pic img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ffd1e1;
    }

    .profile-info h1 {
        font-size: 24px;
        color: #d63384;
        margin-bottom: 10px;
    }

    .profile-info .bio {
        font-size: 16px;
        color: #555;
        margin-bottom: 15px;
    }

    .edit-btn {
        display: inline-block;
        background: linear-gradient(to right, #ff80ab, #ff4081);
        color: #fff;
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: bold;
        text-decoration: none;
        transition: background 0.3s;
    }

    .edit-btn:hover {
        background: #d63384;
    }

    .posts-section {
        margin-top: 30px;
    }

    .section-title {
        font-size: 22px;
        color: #d63384;
        margin-bottom: 20px;
    }

    .post-card {
        background: #fefefe;
        border: 1px solid #ffd1e1;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
    }

    .post-card h3 {
        font-size: 18px;
        color: #d63384;
        margin-bottom: 10px;
    }

    .post-card p {
        font-size: 14px;
        color: #555;
    }

    .btn {
        display: inline-block;
        padding: 10px 15px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: bold;
        text-decoration: none;
        transition: background 0.3s;
    }

    .btn-warning {
        background-color: #ffeb3b;
        color: #000;
    }

    .btn-warning:hover {
        background-color: #fdd835;
    }

    .btn-danger {
        background-color: #ff4081;
        color: #fff;
    }

    .btn-danger:hover {
        background-color: #d63384;
    }
</style>
@endsection
