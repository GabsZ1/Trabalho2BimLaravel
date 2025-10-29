@extends('app')
@section('title', 'Detalhes da Tarefa')

@section('content')
<div class="card">
    <div class="card-header">
        Detalhes da Tarefa {{ $tarefa->titulo }}
    </div>
    <div class="card-body">
        <p>ID: {{ $tarefa->id }}</p>
        <p>Título: {{ $tarefa->titulo }}</p>
        <p>Categoria: {{ $tarefa->categoria ? $tarefa->categoria->nome : 'Sem categoria' }}</p>
        <p>Descrição: {{ $tarefa->descricao }}</p>
        <p>Status: {{ $tarefa->concluido ? 'Concluída' : 'Não concluída' }}</p>

        <a href="{{ route('tarefas.index') }}">Voltar para a lista de produtos</a>
    </div>
</div>
@endsection
