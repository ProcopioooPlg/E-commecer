<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produto;
use app\Models\User;
class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Produto::create([
        'nome' => 'Vestido Floral',
        'preco' => 89.90,
        'imagem' => 'vestido.jpg',
        'categoria' => 'feminino'
    ]);

    Produto::create([
        'nome' => 'Camisa Masculina',
        'preco' => 59.90,
        'imagem' => 'camisa.jpg',
        'categoria' => 'masculino'
    ]);

    Produto::create([
        'nome' => 'Tênis Esportivo',
        'preco' => 120.00,
        'imagem' => 'tenis.jpg',
        'categoria' => 'calcados'
    ]);
    Produto::create([
        'nome' => 'Blusa de time Brasil',
        'preco' => 75.00,
        'imagem' => 'blusaBrasil.png',
        'categoria' => 'blusa, masculino'
    ]);
   
    }
    
}
