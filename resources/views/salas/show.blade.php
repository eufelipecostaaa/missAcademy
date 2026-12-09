

<div class="post-detail">
    <h1>{{ $post->title }}</h1>
    <p>{{ $post->content }}</p>
    <!-- Caso o post pertença ao mentor autenticado, permite editar -->
    @if($post->user_id == auth()->user()->id)
        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">Editar</a>
    @endif
</div>

@endsection
