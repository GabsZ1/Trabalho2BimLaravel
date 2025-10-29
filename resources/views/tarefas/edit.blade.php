@extends('app')
@section('title', 'Editar Tarefa')
@section('content')
<h1>Editar Tarefa</h1>

<form action="{{ route('tarefas.update', $tarefa) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="titulo" class="form-label">Título</label>
        <input
            type="text"
            class="form-control"
            id="titulo"
            name="titulo"
            placeholder="Digite o título da tarefa"
            value="{{ $tarefa->titulo }}">
    </div>

    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label><br>
        <textarea
            class="form-control"
            name="descricao"
            id="descricao"
            rows="3"
            placeholder="Digite a descrição da tarefa">{{ $tarefa->descricao }}</textarea>
    </div>

    <div class="mb-3">
        <label for="categoria_id" class="form-label">Categoria</label>
        <select class="form-select" id="categoria_id" name="categoria_id">
            <option value="">Selecione uma categoria</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    {{ $tarefa->categoria_id == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nome }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-check mb-3">
        <input
            class="form-check-input"
            type="checkbox"
            id="concluido"
            name="concluido"
            value="1"
            {{ $tarefa->concluido ? 'checked' : '' }}>
        <label class="form-check-label" for="concluida">
            Concluída
        </label>
    </div>

    <button class="btn btn-success" type="submit">Salvar</button>
</form>
@endsection
