@extends('templates.middleware', ['titulo' => 'Editar Perfil'])

@section('titulo')
    Editar Perfil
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

    /* Responsividade */
    @media (max-width: 768px) {
        form {
            padding: 15px;
        }

        .btn {
            width: 100%;
            margin-bottom: 10px;
        }
    }
</style>

<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT') <!-- Método PUT para atualização -->

    <!-- Campo para Nome -->
    <div class="mb-3 form-floating">
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required />
        <label for="name">Nome Completo</label>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Campo para Email -->
    <div class="mb-3 form-floating">
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required />
        <label for="email">Seu Email</label>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Campo para Senha
    <div class="mb-3 form-floating">
        <input type="password" class="form-control" id="password" name="password" placeholder="Deixe em branco para não alterar" />
        <label for="password">Senha</label>
    </div>-->

    <!-- Campo para Biografia -->
    <div class="mb-3 form-floating">
        <textarea class="form-control @error('biography') is-invalid @enderror" id="biography" name="biography" rows="4">{{ old('biography', $user->biography) }}</textarea>
        <label for="biography">Biografia</label>
        @error('biography')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Campo para Foto de Perfil -->
    <div class="mb-3">
        <label for="profile_photo" class="form-label">Foto de Perfil</label>
        <input type="file" class="form-control @error('profile_photo') is-invalid @enderror" id="profile_photo" name="profile_photo" />
        @error('profile_photo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="mt-2">
            @if($user->profile_photo)
                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Foto de perfil" width="100" height="100" class="rounded" />
            @else
                <img src="{{ asset('images/default-profile.png') }}" alt="Foto de perfil" width="100" height="100" class="rounded" />
            @endif
        </div>
    </div>

    <!-- Botão de Salvar -->
    <div class="text-center">
        <button type="submit" class="btn btn-success">
            Salvar Alterações
        </button>
    </div>
</form>
@endsection
