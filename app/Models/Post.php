<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'conteudo', 'user_id', 'categoria_id'];

    /**
     * Relacionamento com o User (Autor do Post)
     */

     public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function user() {
        return $this->belongsTo(User::class);  // Define que o Post pertence a um User
    }

    /**
     * Relacionamento com os Comentários
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);  // Define que o Post pode ter muitos Comentários
    }

    /**
     * Relacionamento com as Curtidas
     */
    public function likes()
    {
        return $this->hasMany(Like::class);  // Define que o Post pode ter muitas Curtidas
    }
}
