<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Game::create([
            "nome" => "Minecraft",
            "preco" => 85.20,
            "descricao" => "Estilo Sandbox de mundo aberto, construcao e aventura"
        ]);
    }
}
