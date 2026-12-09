<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class SalasController extends Controller
{
    public function index($mentor_id)
    {
        // Buscando os posts do mentor específico
        $posts = Post::where('user_id', $mentor_id)->get();

        // Passando os posts para a view
        return view('salas.index', compact('posts'));
    }

    public function show($post_id)
    {
        // Exibindo o post específico
        $post = Post::findOrFail($post_id);

        // Passando o post para a view
        return view('salas.show', compact('post'));
    }
}
