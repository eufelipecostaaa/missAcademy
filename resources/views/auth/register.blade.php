<guest-layout>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo-container">
            <div class="crown-icon"></div>
            <h1>Miss Academy</h1>
        </div>
    </nav>

    <!-- Card para o formulário -->
    <div class="form-card">
        <h2>Registrar</h2>
        <p class="subtitle">Crie sua conta para acessar a plataforma</p>

        <!-- Validation Errors -->
        <auth-validation-errors class="mb-4" :errors="$errors" />

        <!-- Estilo CSS -->
        <link rel="stylesheet" href="{{ asset('css/register.css') }}" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Nome e Email em uma linha -->
            <div class="form-row">
                <div class="input-group">
                    <input id="name" type="text" name="name" required autofocus placeholder="Nome completo" />
                </div>
                <div class="input-group">
                    <input id="email" type="email" name="email" required placeholder="Seu email" />
                </div>
            </div>

            <!-- Senha e Confirmar Senha em uma linha -->
            <div class="form-row">
                <div class="input-group">
                    <input id="password" type="password" name="password" required placeholder="Senha" />
                </div>
                <div class="input-group">
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        placeholder="Confirme a senha" />
                </div>
            </div>

            <!-- Tipo de Usuário (menor) -->
            <div class="input-group select-group">
                <select name="type_id" id="type_id" required>
                    @foreach ($types as $item)
                        <option value="{{ $item->id }}">{{ $item->nome }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Ações -->
            <div class="form-actions">
                <p class="login-text">Já possui um cadastro? <a href="{{ route('login') }}">Faça login aqui</a></p>
                <button class="btn">Cadastrar</button>
            </div>
        </form>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Exibir erros do backend com Toastr.js
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    toastr.error("{{ $error }}", "Erro de validação", {
                        closeButton: true,
                        progressBar: true,
                        positionClass: "toast-top-right",
                    });
                @endforeach
            @endif

            // Validação em tempo real do email com debounce
            let emailTimeout;
            document.querySelector('#email').addEventListener('input', function () {
                const email = this.value;
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                // Limpar o timeout anterior
                clearTimeout(emailTimeout);

                // Verificar o email após 500ms de inatividade (debounce)
                emailTimeout = setTimeout(function () {
                    if (!emailRegex.test(email)) {
                        toastr.warning("O email inserido parece inválido.", "Aviso", {
                            closeButton: true,
                            progressBar: true,
                            positionClass: "toast-top-right",
                        });
                    }
                }, 500); // 500ms de debounce
            });
        });
    </script>
</guest-layout>
