@extends('templates.middleware', ['titulo' => "Posts", 'rota' => "posts.create"])

@section('titulo')
    Posts
@endsection

@section('conteudo')
<style>
    .card-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: space-between;
    }

    .post-card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
        width: 100%;
        max-width: 300px;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .post-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .post-card h3 {
        font-size: 20px;
        color: #d63384;
        margin-bottom: 10px;
    }

    .post-card p {
        color: #495057;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .btn-container {
        display: flex;
        gap: 8px;
    }

    .btn-success, .btn-primary, .btn-danger {
        padding: 8px 16px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-success {
        background-color: #28a745;
        color: #ffffff;
        border: none;
        transition: background-color 0.3s ease;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-primary {
        background-color: #d63384;
        color: #ffffff;
        border: none;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #b21b6f;
    }

    .btn-danger {
        background-color: #dc3545;
        color: #ffffff;
        border: none;
        transition: background-color 0.3s ease;
    }

    .btn-danger:hover {
        background-color: #c82333;
    }
</style>

<div class="card-container">
    @foreach ($posts as $item)
        <div class="post-card">
            <h3>{{ $item->titulo }}</h3>
            <p>{{ Str::limit($item->conteudo, 50) }}</p>
            <div class="btn-container">
                @if($item->user_id == Auth::id())
                    @if(UserPermissions::isAuthorized('posts.edit'))
                        <a href="{{ route('posts.edit', $item->id) }}" class="btn btn-success">
                            Editar
                        </a>
                    @endif
                    @if(UserPermissions::isAuthorized('posts.destroy'))
                        <button type="submit" form="form_{{$item->id}}" class="btn btn-danger">
                            Excluir
                        </button>
                    @endif
                @endif
                @if(UserPermissions::isAuthorized('posts.show'))
                    <a href="{{ route('posts.show', $item->id) }}" class="btn btn-primary">
                        Detalhar
                    </a>
                @endif
            </div>
            <form action="{{ route('posts.destroy', $item->id) }}" method="POST" id="form_{{$item->id}}">
                @csrf
                @method('DELETE')
            </form>
        </div>
    @endforeach
</div>
@endsection


