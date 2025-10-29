@extends('app')
@section('title', 'Lista de Tarefas')

@section('content')
<h1>Lista de Tarefas</h1>
<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Título</th>
      <th>Descrição</th>
      <th>Status</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    @foreach($tarefas as $tarefa)
      <tr>
        <td>{{ $tarefa->id }}</td>
        <td>
          <a href="{{ route('tarefas.show', $tarefa) }}">{{ $tarefa->titulo }}</a>
        </td>
        <td>{{ $tarefa->descricao }}</td>
        <td>
          @if($tarefa->concluido)
            Concluído
          @else
            Não concluído
          @endif
	</td>
        <td>
          <a class="btn btn-primary" href="{{ route('tarefas.edit', $tarefa) }}">
            Atualizar
          </a>

          <form action="{{ route('tarefas.destroy', $tarefa) }}" method="POST">
            @csrf
            @method('DELETE')
            <button
              class="btn btn-danger"
              type="submit"
              onclick="return confirm('Deseja realmente excluir?')"
            >
              Apagar
            </button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

<a class="btn btn-success" href="{{ route('tarefas.create') }}">Nova Tarefa</a>
@endsection
