<?php

namespace App\Http\Controllers;

use App\Models\Music;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    public function index()
    {
        $music = Music::withCount('comments')
            ->withAvg('comments', 'rating')
            ->latest()
            ->paginate(10);

        return view('music.index', compact('music'));
    }


    public function show(Music $music)
    {
        $music->load(['comments.user', 'comments' => function ($query) {
            $query->latest();
        }]);

        return view('music.show', compact('music'));
    }

}
