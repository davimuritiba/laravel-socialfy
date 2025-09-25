<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Music;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Music $music)
    {
        $validated = $this->validateComment($request);
        $validated['user_id'] = Auth::id();
        $validated['music_id'] = $music->id;

        Comment::create($validated);

        return redirect()->route('music.show', $music)
            ->with('success', 'Comentário adicionado com sucesso!');
    }

    public function edit(Comment $comment)
    {
        $this->authorizeComment($comment);
        return view('comment.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorizeComment($comment);
        $validated = $this->validateComment($request);
        $comment->update($validated);

        return redirect()->route('music.show', $comment->music)
            ->with('success', 'Comentário atualizado com sucesso!');
    }

    public function destroy(Comment $comment)
    {
        $this->authorizeComment($comment);
        $music = $comment->music;
        $comment->delete();

        return redirect()->route('music.show', $music)
            ->with('success', 'Comentário removido com sucesso!');
    }
}
