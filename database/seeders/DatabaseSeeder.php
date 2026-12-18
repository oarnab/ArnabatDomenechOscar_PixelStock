<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producte;
use App\Models\User;
use Illuminate\Database\Seeder;

// Dades de prova de Pixel Stock · fins a la P2
// Copia aquest fitxer a database/seeders/DatabaseSeeder.php i executa: php artisan migrate:fresh --seed

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuaris: migrate:fresh els esborra, per això es tornen a crear aquí. Contrasenya de tots: password
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@pixelstock.test', 'password' => 'admin123']);

        // Categories
        Categoria::create(['nom' => 'Jocs']);
        Categoria::create(['nom' => 'Consoles']);
        Categoria::create(['nom' => 'Accessoris']);
        Categoria::create(['nom' => 'Edicions de col·leccionista']);

        // 30 productes: [sku, nom, plataforma, preu de venda, categoria]
        $productes = [
            ['NES-0001', 'Super Mario Bros.', 'NES', 39.90, 'Jocs'],
            ['NES-0002', 'The Legend of Zelda', 'NES', 54.50, 'Jocs'],
            ['NES-0003', 'Mega Man 2', 'NES', 44.00, 'Jocs'],
            ['NES-0004', 'Consola NES', 'NES', 149.00, 'Consoles'],
            ['NES-0005', 'Comandament NES', 'NES', 24.90, 'Accessoris'],
            ['SNES-0001', 'Super Metroid', 'SNES', 69.00, 'Jocs'],
            ['SNES-0002', 'Donkey Kong Country', 'SNES', 34.95, 'Jocs'],
            ['SNES-0003', 'Super Mario World', 'SNES', 39.00, 'Jocs'],
            ['SNES-0004', 'Consola Super Nintendo', 'SNES', 169.00, 'Consoles'],
            ['SNES-0005', 'Chrono Trigger (edició completa)', 'SNES', 249.00, 'Edicions de col·leccionista'],
            ['MD-0001', 'Sonic the Hedgehog', 'MEGADRIVE', 24.90, 'Jocs'],
            ['MD-0002', 'Streets of Rage 2', 'MEGADRIVE', 44.90, 'Jocs'],
            ['MD-0003', 'Consola Mega Drive', 'MEGADRIVE', 119.00, 'Consoles'],
            ['MD-0004', 'Comandament de 6 botons', 'MEGADRIVE', 29.90, 'Accessoris'],
            ['GB-0001', 'Tetris', 'GAMEBOY', 19.90, 'Jocs'],
            ['GB-0002', 'Pokémon Red', 'GAMEBOY', 79.00, 'Jocs'],
            ['GB-0003', 'Link\'s Awakening', 'GAMEBOY', 59.00, 'Jocs'],
            ['GB-0004', 'Game Boy clàssica', 'GAMEBOY', 99.00, 'Consoles'],
            ['GB-0005', 'Cable Link', 'GAMEBOY', 14.90, 'Accessoris'],
            ['N64-0001', 'Super Mario 64', 'N64', 49.00, 'Jocs'],
            ['N64-0002', 'GoldenEye 007', 'N64', 39.90, 'Jocs'],
            ['N64-0003', 'Mario Kart 64', 'N64', 54.00, 'Jocs'],
            ['N64-0004', 'Consola Nintendo 64', 'N64', 139.00, 'Consoles'],
            ['N64-0005', 'Rumble Pak', 'N64', 19.00, 'Accessoris'],
            ['N64-0006', 'Zelda: Ocarina of Time (edició daurada)', 'N64', 189.00, 'Edicions de col·leccionista'],
            ['PS-0001', 'Final Fantasy VII', 'PLAYSTATION', 59.90, 'Jocs'],
            ['PS-0002', 'Metal Gear Solid', 'PLAYSTATION', 44.90, 'Jocs'],
            ['PS-0003', 'Crash Bandicoot', 'PLAYSTATION', 29.90, 'Jocs'],
            ['PS-0004', 'Consola PlayStation', 'PLAYSTATION', 89.00, 'Consoles'],
            ['PS-0005', 'Memory Card', 'PLAYSTATION', 12.90, 'Accessoris'],
        ];

        foreach ($productes as [$sku, $nom, $plataforma, $preu, $categoria]) {
            Producte::create([
                'sku' => $sku,
                'nom' => $nom,
                'plataforma' => $plataforma,
                'preu_venda' => $preu,
                'categoria_id' => Categoria::where('nom', $categoria)->value('id'),
            ]);
        }
    }
}
