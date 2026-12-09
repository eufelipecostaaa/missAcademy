<guest-layout>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo-container">
            <div class="crown-icon"></div>
            <h1>Miss Academy</h1>
        </div>
    </nav>

    <!-- Espaço para conteúdo -->
    <div class="content">
        <div class="luxury-container">
            <div class="form-box">
                <h2>Bem-vinda!</h2>
                <p class="subtitle">Conectando talentos à preparação perfeita</p>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4">
                        <p>{{ session('status') }}</p>
                    </div>
                @endif

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="mb-4">
                        <div class="font-medium text-red-600">
                            {{ __('Ops! Algo deu errado.') }}
                        </div>

                        <ul class="mt-3 text-sm text-red-600 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Styles -->
                <link rel="stylesheet" href="{{ asset('css/login.css') }}">

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <label for="email">Email:</label>
                    <input id="email" type="email" name="email" :value="old('email')" placeholder="Digite seu email" required autofocus />

                    <!-- Password -->
                    <label for="password">Senha:</label>
                    <input id="password" type="password" name="password" placeholder="Digite sua senha" required autocomplete="current-password" />

                    <!-- Remember Me -->
                    <div class="remember-me">
                        <input id="remember_me" type="checkbox" name="remember">
                        <label for="remember_me">Lembrar-me</label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn">Entrar</button>
                </form>

                <!-- Register Link -->
                <p class="register-text">
                    Não possui uma conta? <a href="{{ route('register') }}">Cadastre-se aqui</a>
                </p>

                <!-- Forgot Password -->
                @if (Route::has('password.request'))
                    <p class="forgot-password">
                        <a href="{{ route('password.request') }}">Esqueceu sua senha?</a>
                    </p>
                @endif
            </div>
        </div>
    </div>
</guest-layout>
