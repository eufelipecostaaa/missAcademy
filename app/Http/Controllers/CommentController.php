<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request, $postId)
    {
        $request->validate([
            'content' => 'required|max:500',
        ]);

        $post = Post::findOrFail($postId);
        $post->comments()->create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        return back(); // Redireciona para a página do post
    }

    public function destroy($id)
    {
        // Encontre o comentário pelo ID
        $comment = Comment::find($id);

        // Verifique se o comentário existe
        if ($comment) {
            // Verifique se o comentário pertence ao usuário autenticado ou se o usuário tem permissão para excluir
            if ($comment->user_id == auth()->id()) {
                $comment->delete(); // Exclua o comentário
                return redirect()->back()->with('success', 'Comentário excluído com sucesso!');
            }
            return redirect()->back()->with('error', 'Você não tem permissão para excluir este comentário.');
        }

        return redirect()->back()->with('error', 'Comentário não encontrado!');
    }
}
