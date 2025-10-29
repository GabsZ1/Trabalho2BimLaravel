@extends('app')
@section('title', 'Lista de Produtos')

@section('content')
<h1>Lista de produtos</h1>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Quantidade</th>
            <th>Valor</th>
            <th>Descrição</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    <a href="{{ route('products.show', $product) }}">{{ $product->nome }}</a>
                </td>
                <td>{{ $product->quantidade }}</td>
                <td>{{ $product->valor }}</td>
                <td>{{ $product->descricao }}</td>
                <td></td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
