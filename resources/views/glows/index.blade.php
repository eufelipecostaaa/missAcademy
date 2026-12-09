@extends('templates.middleware', ['titulo' => '', 'rota' => 'posts.create'])

@section('titulo')
Comunidade de Glows
@endsection

@section('conteudo')
<style>
    /* Estilos gerais */
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f9f9f9;
        color: #333;
        margin: 0;
        padding: 20px;
    }

    h1, h2 {
        text-align: center;
        color: #d63384;
    }

    form {
        margin-bottom: 30px;
    }

    input[type="text"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
    }

    .button-base {
        background: linear-gradient(to right, #ff80ab, #ff4081);
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
        text-decoration: none;
        display: inline-block;
        font-weight: bold;
    }

    .button-base:hover {
        background: #d63384;
        transform: scale(1.05);
    }

    /* Estilizando os cards */
    .message-container {
        background-color: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 7px;
    }

    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        font-size: 14px;
        color: #555;
    }

    .message-header p {
        margin: 0;
        font-weight: bold;
    }

    .message-body {
        font-size: 16px;
        color: #333;
        flex: 1;
        margin-right: 20px;
    }

    .actions-left {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .actions-left button {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 18px;
        color: #ff4081;
        margin-right: 10px;
        transition: transform 0.2s;
    }

    .actions-left button:hover {
        transform: scale(1.2);
    }

    .actions-right {
        display: flex;
        align-items: center;
        justify-content: flex; /* Alinhamento dos botões à direita */
        gap: 10px; /* Espaçamento entre os botões */
    }

    .actions-right button {
        margin-left: 0px;
    }

    /* Foto do usuário */
    .user-photo {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 10px;
    }

    .profile-pic img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    /* Modal para edição */
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background-color: #fff;
        margin: 10% auto;
        padding: 20px;
        border-radius: 8px;
        width: 50%;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        position: relative;
    }

    .close {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 20px;
        cursor: pointer;
        color: #555;
    }

    .close:hover {
        color: #d63384;
    }

    .no-messages {
        font-size: 16px;
        color: #555;
        text-align: center;
        margin-top: 20px;
    }

    .like-container {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        margin-top: 5px;
    }

    .like-button {
        background: none;
        border: none;
        cursor: pointer;
        transition: transform 0.2s;
    }

    .like-button i {
        font-size: 20px;
        color: #d63384;
    }

    .like-button:hover i {
        transform: scale(1.2);
    }

    .like-count {
        font-size: 14px;
        color: #555;
    }

</style>

<h1>Comunidade-Miss Academy</h1>
<p style="text-align: center; font-size: 18px; color: #555; margin-top: 10px;">
    Um espaço seguro e acolhedor para tirar dúvidas, compartilhar experiências e criar conexões entre candidatas e mentores. Aqui, todos têm a oportunidade de aprender e crescer juntos!
</p>

@auth
    <form action="{{ route('glows.store') }}" method="POST">
        @csrf
        <label for="message">Nova mensagem:</label>
        <input type="text" id="message" name="message" required placeholder="Escreva sua mensagem...">
        <button class="button-base" type="submit">Enviar</button>
    </form>
@endauth

<h2>Glows</h2>
@forelse ($glows as $glow)
    <div class="message-container">

        <div class="actions-left">
            <!-- Foto do usuário -->
            <div class="profile-pic">
                <img src="{{ $glow->user->profile_photo ? asset('storage/' . $glow->user->profile_photo) : asset('images/default-profile.png') }}" alt="Foto de perfil">
            </div>
        </div>
        <div class="likes">
            <div class="like-container">
                <div><form action="{{ $glow->isLikedBy(auth()->user()) ? route('glows.unlike', $glow) : route('glows.like', $glow) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="like-button">
                        <i class="{{ $glow->isLikedBy(auth()->user()) ? 'fas' : 'far' }} fa-heart"></i>
                    </button>
                </form>
            </div>
                <div><span class="like-count">({{ $glow->likes->count() }})</span></div>
            </div>
        </div>

        <div class="message-body">
            <div class="message-header">
                <p>
                    <strong>{{ $glow->user->name }}</strong>
                    -
                    <span style="font-style: italic; color: #6c757d;">
                        {{ $glow->user->type_id === 1 ? 'Candidata' : 'Mentor(a)' }}
                    </span>
                    - {{ \Carbon\Carbon::parse($glow->published_at)->format('d/m/Y H:i') }}
                </p>
            </div>
            <p>{{ $glow->message }}</p>
        </div>




        <div class="actions-right">
            @auth
                @if (Auth::id() === $glow->user_id || (Auth::user()->type_id === 2 && $glow->user->type_id === 1))
                    <div><button class="button-base" onclick="openEditModal('editForm-{{ $glow->id }}')">Editar</button></div>
                    <div><form action="{{ route('glows.destroy', $glow) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="button-base" type="submit">Excluir</button>
                    </form></div>
                @endif
            @endauth
        </div>
    </div>

    <!-- Modal de edição -->
    <div id="editForm-{{ $glow->id }}" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal('editForm-{{ $glow->id }}')">&times;</span>
            <form action="{{ route('glows.update', $glow) }}" method="POST">
                @csrf
                @method('PUT')
                <label for="message">Editar mensagem:</label>
                <input type="text" name="message" value="{{ $glow->message }}" required>
                <br><br>
                <button class="button-base" type="submit">Salvar</button>
                <button class="button-base" type="button" onclick="closeEditModal('editForm-{{ $glow->id }}')">Cancelar</button>
            </form>
        </div>
    </div>
@empty
    <p class="no-messages">Nenhuma mensagem encontrada.</p>
@endforelse

<script>
    function openEditModal(modalId) {
        document.getElementById(modalId).style.display = 'block';
    }

    function closeEditModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
</script>
@endsection
