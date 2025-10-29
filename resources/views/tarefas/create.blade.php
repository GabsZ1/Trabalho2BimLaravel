@extends('app')

@section('title', 'Nova Tarefa')

@section('content')
<h1>Nova Tarefa</h1>

<form action="{{ route('tarefas.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="titulo" class="form-label">Título</label>
        <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Digite o título da tarefa" required>
    </div>

    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea class="form-control" id="descricao" name="descricao" rows="3" placeholder="Digite a descrição"></textarea>
    </div>

    <div class="mb-3">
        <label for="categoria_id" class="form-label">Categoria</label>
        <select class="form-select" id="categoria_id" name="categoria_id" required>
            <option value="">Selecione uma categoria</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}">{{ $categoria->nome }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="concluido" name="concluido" value="1">
        <label for="concluido" class="form-check-label">Concluída</label>
    </div>

    <button class="btn btn-success" type="submit">Salvar</button>
</form>
@endsection
