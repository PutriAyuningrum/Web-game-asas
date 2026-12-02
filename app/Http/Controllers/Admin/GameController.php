<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with('category')->latest()->get();

        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.games.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'usage_guide' => ['nullable', 'string'],
            'play_url' => ['nullable', 'url', 'max:255'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'video_file' => ['nullable', 'mimetypes:video/mp4,video/webm,video/ogg', 'max:51200'],
            'is_playable' => ['nullable', 'boolean'],
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('games/thumbnails', 'public');
        }

        $videoPath = null;
        if ($request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('games/videos', 'public');
        }

        Game::create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::lower(Str::random(4)),
            'description' => $data['description'],
            'usage_guide' => $data['usage_guide'] ?? null,
            'play_url' => $data['play_url'] ?? null,
            'video_url' => $data['video_url'] ?? null,
            'thumbnail' => $thumbnailPath,
            'video_path' => $videoPath,
            'is_playable' => $request->boolean('is_playable'),
        ]);

        return redirect()->route('admin.games.index')
            ->with('success', 'Data gim berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.games.edit', compact('game', 'categories'));
    }

    public function update(Request $request, Game $game)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'usage_guide' => ['nullable', 'string'],
            'play_url' => ['nullable', 'url', 'max:255'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'video_file' => ['nullable', 'mimetypes:video/mp4,video/webm,video/ogg', 'max:51200'],
            'is_playable' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($game->thumbnail) {
                Storage::disk('public')->delete($game->thumbnail);
            }
            $game->thumbnail = $request->file('thumbnail')->store('games/thumbnails', 'public');
        }

        if ($request->hasFile('video_file')) {
            if ($game->video_path) {
                Storage::disk('public')->delete($game->video_path);
            }
            $game->video_path = $request->file('video_file')->store('games/videos', 'public');
        }

        $game->update([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'usage_guide' => $data['usage_guide'] ?? '',
            'play_url' => $data['play_url'] ?? null,
            'video_url' => $data['video_url'] ?? null,
            'thumbnail' => $game->thumbnail,
            'video_path' => $game->video_path,
            'is_playable' => $request->boolean('is_playable'),
        ]);

        return redirect()->route('admin.games.index')
            ->with('success', 'Data gim berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        if ($game->thumbnail) {
            Storage::disk('public')->delete($game->thumbnail);
        }
        if ($game->video_path) {
            Storage::disk('public')->delete($game->video_path);
        }

        $game->delete();

        return redirect()->route('admin.games.index')
            ->with('success', 'Data gim berhasil dihapus.');
    }
}