<?php

namespace Database\Seeders;

use App\Models\Music;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class MusicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar usuários de exemplo
        $users = [
            User::create([
                'name' => 'João Silva',
                'email' => 'joao@example.com',
                'password' => bcrypt('12345678'),
            ]),
            User::create([
                'name' => 'Maria Santos',
                'email' => 'maria@example.com',
                'password' => bcrypt('12345678'),
            ]),
            User::create([
                'name' => 'Pedro Costa',
                'email' => 'pedro@example.com',
                'password' => bcrypt('12345678'),
            ]),
        ];

        // Criar músicas de exemplo
        $musics = [
            Music::create([
                'title' => 'Bohemian Rhapsody',
                'artist' => 'Queen',
                'album' => 'A Night at the Opera',
                'genre' => 'Rock',
                'release_year' => 1975,
            ]),
            Music::create([
                'title' => 'Imagine',
                'artist' => 'John Lennon',
                'album' => 'Imagine',
                'genre' => 'Pop',
                'release_year' => 1971,
            ]),
            Music::create([
                'title' => 'Hotel California',
                'artist' => 'Eagles',
                'album' => 'Hotel California',
                'genre' => 'Rock',
                'release_year' => 1976,
            ]),
            Music::create([
                'title' => 'Billie Jean',
                'artist' => 'Michael Jackson',
                'album' => 'Thriller',
                'genre' => 'Pop',
                'release_year' => 1982,
            ]),
            Music::create([
                'title' => 'Stairway to Heaven',
                'artist' => 'Led Zeppelin',
                'album' => 'Led Zeppelin IV',
                'genre' => 'Rock',
                'release_year' => 1971,
            ]),
        ];

        // Criar comentários de exemplo
        $comments = [
            // Comentários para Bohemian Rhapsody
            Comment::create([
                'user_id' => $users[0]->id,
                'music_id' => $musics[0]->id,
                'content' => 'Uma obra-prima absoluta! A mistura de estilos é genial.',
                'rating' => 5,
            ]),
            Comment::create([
                'user_id' => $users[1]->id,
                'music_id' => $musics[0]->id,
                'content' => 'Clássico atemporal. Freddie Mercury era um gênio!',
                'rating' => 5,
            ]),
            
            // Comentários para Imagine
            Comment::create([
                'user_id' => $users[2]->id,
                'music_id' => $musics[1]->id,
                'content' => 'Mensagem poderosa e melodia inesquecível.',
                'rating' => 5,
            ]),
            Comment::create([
                'user_id' => $users[0]->id,
                'music_id' => $musics[1]->id,
                'content' => 'Uma das canções mais importantes da história da música.',
                'rating' => 4,
            ]),
            
            // Comentários para Hotel California
            Comment::create([
                'user_id' => $users[1]->id,
                'music_id' => $musics[2]->id,
                'content' => 'Solo de guitarra lendário! Música perfeita.',
                'rating' => 5,
            ]),
            Comment::create([
                'user_id' => $users[2]->id,
                'music_id' => $musics[2]->id,
                'content' => 'Atmosfera única e letra misteriosa.',
                'rating' => 4,
            ]),
            
            // Comentários para Billie Jean
            Comment::create([
                'user_id' => $users[0]->id,
                'music_id' => $musics[3]->id,
                'content' => 'Rei do Pop no seu melhor! Batida inconfundível.',
                'rating' => 5,
            ]),
            Comment::create([
                'user_id' => $users[1]->id,
                'music_id' => $musics[3]->id,
                'content' => 'Música que define uma era. Michael era único.',
                'rating' => 5,
            ]),
            
            // Comentários para Stairway to Heaven
            Comment::create([
                'user_id' => $users[2]->id,
                'music_id' => $musics[4]->id,
                'content' => 'Epic rock em sua forma mais pura. Solo lendário!',
                'rating' => 5,
            ]),
            Comment::create([
                'user_id' => $users[0]->id,
                'music_id' => $musics[4]->id,
                'content' => 'Led Zeppelin no auge. Música que transcende o tempo.',
                'rating' => 5,
            ]),
        ];
    }
}
