<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Recuperar o usuário logado
        $user = Auth::user();  // Adicionando a variável $user

        // Recuperar os posts do usuário logado
        $posts = Post::where('user_id', Auth::id())->get();

        // Se o usuário for do tipo '2', vamos também carregar os posts curtidos
        if ($user->type_id == 2) {
            // Carregar os posts curtidos
            $likedPosts = Like::where('user_id', Auth::id())
                              ->with('post')
                              ->get()
                              ->pluck('post');
        } else {
            $likedPosts = Like::where('user_id', Auth::id())
                               ->with('post')
                               ->get()
                               ->pluck('post');
        }

        // Passando $user para a view
        return view('dashboard', compact('posts', 'likedPosts', 'user'));
    }
}
