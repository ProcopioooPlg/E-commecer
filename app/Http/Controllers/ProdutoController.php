<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;
use App\Models\Categoria;

class ProdutoController extends Controller
{
    public function index()
    {
        $produtos = Produto::all();
        return view('home', compact('produtos'));
    }

public function categoria($nome)
{
    // Busca produtos conectados à categoria (ignorando maiúsculas/minúsculas)
    $produtos = Produto::whereHas('categorias', function($query) use ($nome) {
        $query->whereRaw('LOWER(nome) = ?', [strtolower($nome)]);
    })->get();
    
    return view('home', compact('produtos'));
}
  
    
    public function buscar(Request $request)
    {
        $buscar = $request->input('buscar');
        $produtos = Produto::where('nome', 'LIKE', "%{$buscar}%")
            ->orWhere('categoria', 'LIKE', "%{$buscar}%")
            ->get();
        return view('home', compact('produtos'));
    }

    public function create()
    {
        return view('admin.create');
    }

   public function store(Request $request)
{
    $produto = new Produto();
    $produto->nome = $request->nome;
    $produto->preco = $request->preco;
    // REMOVA COMPLETAMENTE a linha do categoria
    
    if ($request->hasFile('imagem')) {
        $imagem = $request->file('imagem');
        $nomeImagem = time() . '.' . $imagem->extension();
        $destino = public_path('imagens');
        $imagem->move($destino, $nomeImagem);
        $produto->imagem = $nomeImagem;
    }
    
    $produto->save();
    
    // Adicione esta parte para associar a categoria
    if ($request->has('categoria') && !empty($request->categoria)) {
        // Busca ou cria a categoria pelo nome
        $categoria = Categoria::firstOrCreate(['nome' => $request->categoria]);
        // Associa a categoria ao produto
        $produto->categorias()->attach($categoria->id);
    } else {
        // Se não foi enviada categoria, associa à categoria 'geral'
        $categoriaGeral = Categoria::firstOrCreate(['nome' => 'geral']);
        $produto->categorias()->attach($categoriaGeral->id);
    }
    
    return redirect()->route('products.index')
        ->with('success', 'Produto criado com sucesso!');
}

    public function show($id)
    {
        $produto = Produto::findOrFail($id);
        return view('admin.show', compact('produto'));
    }

    // MÉTODO CORRIGIDO
    public function destroy($id)
    {
        try {
            $produto = Produto::findOrFail($id);
            
            if ($produto->imagem) {
                $caminhoImagem = public_path('imagens/' . $produto->imagem);
                if (file_exists($caminhoImagem)) {
                    unlink($caminhoImagem);
                }
            }

            $produto->delete();

            return redirect()->route('products.index')
                ->with('success', 'Produto deletado com sucesso!');
                
        } catch (\Exception $e) {
            return redirect()->route('products.index')
                ->with('error', 'Produto não encontrado!');
        }
    }

    // MÉTODO DO FORMULÁRIO
    public function deleteForm()
    {
        return view('admin.delete');
    }
    
    public function dashboard()
    {
        $produtos = Produto::all();
        return view('admin.dashboard', compact('produtos'));
    }
}