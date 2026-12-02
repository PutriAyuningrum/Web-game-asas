<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Game::with('category')->latest();

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where('title', 'like', '%' . $search . '%');
        }

        $games = $query->get();

        return view('home', compact('games', 'categories'));
    }

    public function show(Game $game)
    {
        $game->load('category');

        return view('games.show', compact('game'));
    }
}