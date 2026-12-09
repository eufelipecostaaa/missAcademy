@extends('templates.middleware', ['titulo' => '', 'rota' => 'posts.create'])

@section('titulo')
@endsection

<!-- Outros links -->
<link href="{{ asset('css/home.css') }}" rel="stylesheet">

<x-app-layout class="custom-layout">
    <body>
        <x-slot name="header"></x-slot>

        

        <div class="min-h-screen gradient-section">
     
        <div class="banner">
    <!-- Imagem da esquerda 
    <div class="banner-image-left">
        <img src="image-left.png" alt="Imagem à esquerda">
    </div>-->

    <!-- Conteúdo central -->
    <div class="banner-content">
        <h1 class="banner-title">Bem-vindo ao Mundo da Beleza</h1>
        <p class="banner-description">Explore os melhores conteúdos e conecte-se com mentores especializados.</p>
        <button class="detalhar"><a href="{{ route('dashboard') }}" class="px-6 py-3 text-white bg-blue-600 rounded-full hover:bg-blue-700 transition duration-300">Meu Perfil</a></button>
    </div>

    <!-- Imagem da direita 
    <div class="banner-image-right">
        <img src="image-right.png" alt="Imagem à direita">
    </div>-->
</div>
            <!-- Escolha entre mentores ou posts -->

            <div class="py-12">
    <div class="flex justify-center mb-8">
        <button id="btn-mentores" class="px-6 py-3 mr-4 text-white bg-gradient-to-r from-teal-400 to-teal-600 rounded-lg shadow-lg hover:from-teal-500 hover:to-teal-700 transition duration-300 transform hover:scale-105">Listar Mentores</button>
        <button id="btn-posts" class="px-6 py-3 text-white bg-gradient-to-r from-green-400 to-green-600 rounded-lg shadow-lg hover:from-green-500 hover:to-green-700 transition duration-300 transform hover:scale-105">Listar Posts</button>
    </div>

    <div id="mentores-section" class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <p class="mb-6 text-2xl font-semibold text-center text-gray-800">Conheça os mentores disponíveis para ajudá-lo em sua jornada. Entre nas salas para obter mais orientações e dicas.</p>
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($mentores as $mentor)
                <div class="overflow-hidden bg-white rounded-lg shadow-lg transform transition-transform hover:scale-105 hover:shadow-xl flex flex-col justify-between">
                    <!-- Conteúdo do card -->
                    <div class="p-6 flex flex-col justify-between flex-grow">
                        <h3 class="text-xl font-semibold text-gray-800 text-center">{{ $mentor->name }}</h3>
                        <p class="mb-4 text-sm text-gray-600 text-center">{{ $mentor->biography ?? 'Bem-vindos à minha sala de miss! Como mentor especializado em concursos de beleza, estou aqui para orientar e apoiar você na sua jornada de preparação. Juntos, vamos desenvolver suas habilidades, aumentar sua confiança e garantir que você esteja pronta para brilhar em cada etapa. Venha se preparar comigo e dê um passo importante rumo ao seu sucesso!' }}</p>
                    </div>
                    <!-- Botão fixo na parte inferior -->
                    <button class="ver w-full mt-4">
                        <a href="{{ route('salas.index', $mentor->id) }}" class="px-6 py-3 text-white bg-blue-600 rounded-full hover:bg-blue-700 transition duration-300">Entrar na Sala</a>
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <div id="posts-section" class="hidden mx-auto max-w-7xl sm:px-6 lg:px-8">
        <p class="mb-6 text-2xl font-semibold text-center text-gray-800">Veja os posts mais recentes sobre temas importantes para seu desenvolvimento. Não perca nenhum conteúdo relevante!</p>
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <div class="overflow-hidden bg-white rounded-lg shadow-lg transform transition-transform hover:scale-105 hover:shadow-xl flex flex-col justify-between">
                    <!-- Conteúdo do card -->
                    <div class="p-6 flex flex-col justify-between flex-grow">
                        <h5 class="mb-2 text-xl font-semibold text-gray-800 text-center card-title">{{ $post->titulo }}</h5>
                        <p class="mb-4 text-gray-600 text-center">{{ Str::limit($post->conteudo, 100) }}</p>
                    </div>
                    <!-- Botão fixo na parte inferior -->
                    <button class="ver w-full mt-4">
                        <a href="{{ route('posts.show', $post->id) }}" class="px-6 py-3 text-white bg-gradient-to-r from-green-400 to-green-600 rounded-full hover:from-green-500 hover:to-green-700 transition duration-300">Ver Post</a>
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</div>



        </div>
    </body>
</x-app-layout>

<script>
    document.getElementById('btn-mentores').addEventListener('click', function() {
        document.getElementById('mentores-section').classList.remove('hidden');
        document.getElementById('posts-section').classList.add('hidden');
    });

    document.getElementById('btn-posts').addEventListener('click', function() {
        document.getElementById('mentores-section').classList.add('hidden');
        document.getElementById('posts-section').classList.remove('hidden');
    });
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('button');
        buttons.forEach(button => {
            button.addEventListener('click', () => {
                buttons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
            });
        });
    });
</script>
