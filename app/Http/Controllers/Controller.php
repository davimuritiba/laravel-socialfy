<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    protected function validateComment(Request $request)
    {
        return $request->validate([
            'content' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);
    }

    protected function authorizeComment(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'Você não tem permissão para editar este comentário.');
        }
    }
}
