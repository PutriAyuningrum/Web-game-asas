<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Akun Admin 
        User::updateOrCreate(
            ['email' => 'admin@asas.test'],
            [
                'name' => 'Admin Studio',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // 1 Akun User tes
        User::updateOrCreate(
            ['email' => 'user@asas.test'],
            [
                'name' => 'Player Uji',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        // Kategori
        $horror = Category::updateOrCreate(
            ['slug' => 'horror'],
            ['name' => 'Horror']
        );

        $survival = Category::updateOrCreate(
            ['slug' => 'survival'],
            ['name' => 'Survival']
        );

        // 1 Gim Utama (Bisa Dimainkan setelah login) tes ajh
        Game::updateOrCreate(
            ['slug' => 'escape-school'],
            [
                'category_id' => $horror->id,
                'title' => 'Escape School',
                'is_playable' => true,
                'thumbnail' => null,
                'video_url' => null,
                'video_path' => null,
                'play_url' => 'https://juanpraba.itch.io/escape-school',
                'description' => 'Gim 3D bertema bertahan hidup dan melarikan diri dari lingkungan sekolah yang mencekam.',
                'usage_guide' => 'Gunakan WASD untuk bergerak, Mouse untuk melihat sekitar, dan klik tombol Mainkan setelah login.',
            ]
        );

        // Gim Pelengkap (Non-playable / hanya pelengkap) tes doang
        Game::updateOrCreate(
            ['slug' => 'island-raft-showcase'],
            [
                'category_id' => $survival->id,
                'title' => 'Island Raft (Pelengkap)',
                'is_playable' => false,
                'thumbnail' => null,
                'video_url' => null,
                'video_path' => null,
                'play_url' => null,
                'description' => 'Proyek gim pelengkap di katalog sebagai showcase studio.',
                'usage_guide' => 'Gim pelengkap — belum dibuka untuk dimainkan.',
            ]
        );
    }
}