<style>
    /* Estilo do contêiner centralizado */
    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background-color: #f1f1f1; /* Cor de fundo opcional */
    }

    /* Estilo do formulário */
    .auth-card {
        width: 100%;
        max-width: 400px;
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Estilo dos títulos */
    .auth-card h2 {
        font-size: 24px;
        color: #d63384;
        margin-bottom: 20px;
    }

    .auth-card p {
        color: #555;
        font-size: 14px;
        margin-bottom: 20px;
    }

    /* Inputs */
    .form-control {
        border: 1px solid #d63384;
        border-radius: 4px;
        padding: 12px;
        font-size: 14px;
        width: 100%;
        margin-bottom: 10px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-control:focus {
        border-color: #ff80ab;
        box-shadow: 0px 0px 5px rgba(214, 51, 132, 0.5);
        outline: none;
    }

    /* Botão */
    .btn-primary {
        background-color: #ff80ab;
        color: #ffffff;
        padding: 10px 20px;
        border-radius: 4px;
        font-size: 16px;
        transition: background-color 0.3s;
        border: none;
        cursor: pointer;
        width: 100%;
    }

    .btn-primary:hover {
        background-color: #ff4081;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .auth-card {
            padding: 15px;
        }

        .btn-primary {
            width: 100%;
        }
    }
</style>

<div class="container">
    <div class="auth-card">
        <h2>Recuperar Senha</h2>
        <p>Esqueceu sua senha? Sem problemas. Informe seu endereço de e-mail e enviaremos um link de redefinição de senha para você.</p>

        <!-- Session Status -->
        @if(session('status'))
            <div class="alert alert-success mb-4">
                {{ session('status') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus />
            </div>

            <div class="flex items-center justify-end mt-4">
                <button type="submit" class="btn-primary">
                    Enviar Link de Redefinição
                </button>
            </div>
        </form>
    </div>
</div>