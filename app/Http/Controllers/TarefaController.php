<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    public function index(){

        $tarefas = Tarefa::with('categoria')->get();

        return view('tarefas.index', [
            'tarefas' => $tarefas
        ]);
    }

    public function show(int $id){
        $tarefa = Tarefa::find($id);

        return view('tarefas.show', [
            'tarefa' => $tarefa
        ]);
    }

    public function create()
    {
        // Busca todas as categorias no banco
        $categorias = \App\Models\Categoria::all();

        // Retorna a view e passa as categorias pra ela
        return view('tarefas.create', [
            'categorias' => $categorias
        ]);
    }


    public function store(Request $request)
    {
        $dados = $request->except('_token');

        $dados['concluido'] = $request->has('concluido') ? 1 : 0;

        Tarefa::create($dados);

        return redirect('/tarefas');
    }

    public function edit(int $id)
    {
        $tarefa = Tarefa::findOrFail($id); // melhor usar findOrFail pra lançar 404 se não existir
        $categorias = \App\Models\Categoria::all(); // busca todas as categorias

        return view('tarefas.edit', [
            'tarefa' => $tarefa,
            'categorias' => $categorias // envia para a view
        ]);
    }

    public function update(int $id, Request $request)
    {
        $tarefa = Tarefa::findOrFail($id);

        $tarefa->update([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'categoria_id' => $request->categoria_id,
            // checkbox: se não estiver marcado, salva false
            'concluido' => $request->has('concluido')
        ]);

        return redirect('/tarefas');
    }

    public function destroy(int $id)
    {
        $tarefa = Tarefa::find($id);
        $tarefa->delete();

        return redirect('/tarefas');
    }
}
