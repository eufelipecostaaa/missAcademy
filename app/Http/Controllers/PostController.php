<?php

namespace App\Http\Controllers;

use App\Facades\UserPermissions;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\Categoria;

class PostController extends Controller
{

    public function index()
    {

        if (!UserPermissions::isAuthorized('posts.index')) {
            abort(403);
        }

        $posts = Post::orderBy('titulo')->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {

        if (!UserPermissions::isAuthorized('posts.create')) {
            abort(403);
        }

        $categorias = Categoria::all();
        return view('posts.create', compact('categorias'));
    }

    public function store(Request $request) {
        $request->validate([
            'titulo' => 'required|max:255',
            'youtube_url' => 'nullable|url',  // Validação para a URL do vídeo
            'conteudo' => 'required|max:255',
            'categoria_id' => 'nullable|exists:categorias,id',
        ]);
    
        $obj = new Post();
        $obj->titulo = mb_strtoupper($request->titulo, 'UTF-8');
        $obj->conteudo = $request->conteudo;
        $obj->user_id = auth()->id();  // Associa o user_id ao post
        $obj->youtube_url = $request->youtube_url;
        $obj->categoria_id = $request->categoria_id;
        $obj->save();
    
        // Redireciona para a página de exibição do post recém-criado
        return redirect()->route('posts.show', ['post' => $obj->id]);
    }
    

    public function show($id)
    {

        if (!UserPermissions::isAuthorized('posts.show')) {
            abort(403);
        }

        $post = Post::find($id);

        if (isset($post)) {
            return view('posts.show', compact('post'));
        }

        return "<h1>Post não Encontrado!</h1>";
    }

    public function edit($id)
{
    if (!UserPermissions::isAuthorized('posts.edit')) {
        abort(403);
    }

    $post = Post::find($id);
    $categorias = Categoria::all(); // Obtém todas as categorias

    if (isset($post)) {
        return view('posts.edit', compact('post', 'categorias'));
    }

    return "<h1>Post não Encontrado!</h1>";
}

public function update(Request $request, $id)
{
    $request->validate([
        'titulo' => 'required|max:255',
        'conteudo' => 'required|max:255',
        'categoria_id' => 'nullable|exists:categorias,id',
    ]);

    $obj = Post::find($id);

    if (isset($obj)) {
        $obj->titulo = mb_strtoupper($request->titulo, 'UTF-8');
        $obj->conteudo = $request->conteudo;
        $obj->categoria_id = $request->categoria_id; // Atualiza a categoria
        $obj->user_id = auth()->id(); // Associa o user_id ao post
        $obj->save();

        return redirect()->route('posts.index');
    }

    return "<h1>Post não Encontrado!</h1>";
}

    public function destroy($id)
    {

        if (!UserPermissions::isAuthorized('posts.destroy')) {
            abort(403);
        }

        $obj = Post::find($id);

        if (isset($obj)) {
            $obj->delete();
            return redirect()->route('dashboard');
        }

        return "<h1>Post não Encontrado!</h1>";
    }
}
