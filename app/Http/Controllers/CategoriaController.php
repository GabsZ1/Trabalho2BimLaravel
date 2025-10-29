<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(){
        $categorias = Categoria::get();
        return view('categorias.index', [
            'categorias' => $categorias
        ]);
    }

    public function show(int $id){
        $categoria = Categoria::find($id);

        return view('categorias.show', [
            'categoria' => $categoria
        ]);
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $dados = $request->except('_token');

        Categoria::create($dados);

        return redirect('/categorias');
    }

    public function edit(int $id)
    {
        $categoria = Categoria::find($id);

        return view('categorias.edit', [
            'categoria' => $categoria
        ]);
    }

    public function destroy(int $id)
    {
        $categoria = Categoria::find($id);
        $categoria->delete();

        return redirect('/categorias');
    }
}
