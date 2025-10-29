@extends('app')
@section('title', 'Detalhes do Produto')

@section('content')
<div class="card">
    <div class="card-header">
        Detalhes do Produto {{ $product->nome }}
    </div>
    <div class="card-body">
        <p>ID: {{ $product->id }}</p>
        <p>Nome: {{ $product->nome }}</p>
        <p>Quantidade: {{ $product->quantidade }}</p>
        <p>Valor: {{ $product->valor }}</p>
        <p>Descrição: {{ $product->descricao }}</p>

        <a href="{{ route('products.index') }}">Voltar para a lista de produtos</a>
    </div>
</div>
@endsection
