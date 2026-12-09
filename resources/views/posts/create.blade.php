@extends('templates.middleware', ['titulo' => 'Novo Post'])

@section('titulo')
    Criar Novo Post
@endsection

@section('conteudo')
<style>
    /* Estilo do formulário */
    form {
        max-width: 600px;
        margin: 0 auto;
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Títulos */
    label {
        font-size: 16px;
        font-weight: bold;
        color: #d63384;
    }

    /* Inputs e Textareas */
    .form-control, .form-select {
        border: 1px solid #d63384;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        box-shadow: 0px 0px 5px rgba(214, 51, 132, 0.5);
        border-color: #ff80ab;
    }

    /* Feedback de erro */
    .invalid-feedback {
        color: #e63946;
        font-size: 14px;
    }

    /* Botões */
    .btn {
        padding: 10px 20px;
        font-size: 16px;
        border-radius: 4px;
        transition: background-color 0.3s, color 0.3s;
        border: none;
    }

    .btn-secondary {
        background-color: #d63384;
        color: #ffffff;
    }

    .btn-secondary:hover {
        background-color: #c2185b;
    }

    .btn-success {
        background-color: #ff80ab;
        color: #ffffff;
    }

    .btn-success:hover {
        background-color: #ff4081;
    }

    /* Organização dos botões */
    .row:last-child {
        display: flex;
        justify-content: space-between;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        form {
            padding: 15px;
        }

        .btn {
            width: 100%;
            margin-bottom: 10px;
        }

        .row:last-child {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>

<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <!-- Campo para o Título -->
    <div class="row">
        <div class="col">
            <div class="mb-3 form-floating">
                <input type="text" class="form-control @error('titulo') is-invalid @enderror" name="titulo"
                    value="{{ old('titulo') }}" />
                <label for="titulo">Título do Post</label>
                @error('titulo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Campo para o Conteúdo -->
    <div class="row">
        <div class="col">
            <div class="mb-3 form-floating">
                <textarea class="form-control @error('conteudo') is-invalid @enderror" name="conteudo">{{ old('conteudo') }}</textarea>
                <label for="conteudo">Conteúdo do Post</label>
                @error('conteudo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Campo para URL do Vídeo -->
    <div class="row">
        <div class="col">
            <div class="mb-3 form-floating">
                <input type="url" class="form-control @error('youtube_url') is-invalid @enderror" name="youtube_url"
                    value="{{ old('youtube_url') }}" />
                <label for="youtube_url">URL do Vídeo (YouTube)</label>
                @error('youtube_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Campo para Categoria -->
    <div class="row">
        <div class="col">
            <div class="mb-3 form-floating">
                <select class="form-control @error('categoria_id') is-invalid @enderror" name="categoria_id">
                    <option value="">Selecione uma categoria</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->nome }}
                        </option>
                    @endforeach
                </select>
                <label for="categoria_id">Categoria</label>
                @error('categoria_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Botões de Ação -->
    <div class="row">
        <div class="col">
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                Voltar
            </a>
            <button type="submit" class="btn btn-success">
                Criar Post
            </button>
        </div>
    </div>
</form>
@endsection


