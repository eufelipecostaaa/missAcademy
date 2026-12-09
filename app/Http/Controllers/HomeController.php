<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $mentores = User::where('type_id', 2)->get(); // Lista mentores
    $posts = Post::all(); // Lista todos os posts

    // Passa ambos os dados para a view
    return view('home.index', compact('mentores', 'posts'));
}
}
