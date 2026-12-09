<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Like;


class LikeController extends Controller
{
    public function store($postId)
    {
        $post = Post::findOrFail($postId);

        // Verifica se o usuário já curtiu o post
        if ($post->likes()->where('user_id', auth()->id())->exists()) {
            return back(); // Caso o usuário já tenha curtido, não faz nada
        }

        // Cria a curtida
        $post->likes()->create([
            'user_id' => auth()->id(),
        ]);

        return back(); // Redireciona de volta ao post
    }

    public function destroy($postId)
    {
        // Encontre o post
        $post = Post::find($postId);

        // Verifique se o post existe
        if ($post) {
            // Verifique se o usuário já curtiu o post
            $like = $post->likes()->where('user_id', auth()->id())->first();

            if ($like) {
                $like->delete(); // Remova a curtida
                return redirect()->back()->with('success', 'Curtida removida com sucesso!');
            }
            return redirect()->back()->with('error', 'Você ainda não curtiu este post.');
        }

        return redirect()->back()->with('error', 'Post não encontrado!');
    }
}
