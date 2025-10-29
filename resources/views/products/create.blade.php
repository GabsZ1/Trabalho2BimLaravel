@extends('app')
@section('title', 'Novo Produto')
@section('content')
<h1>Novo Produto</h1>

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite o Nome">
    </div>

    <div class="mb-3">
        <label for="quantidade" class="form-label">Quantidade</label>
        <input type="text" class="form-control" id="quantidade" name="quantidade" placeholder="Insira a quantidade">
    </div>

    <div class="mb-3">
        <label for="valor" class="form-label">Valor</label>
        <input type="text" class="form-control" id="valor" name="valor" placeholder="Insira o valor">
    </div>

    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label><br>
        <textarea name="descricao" id="descricao" rows="3" placeholder="Digite uma Descrição"></textarea>
    </div>

    <button class="btn btn-success" type="submit">Enviar</button>
</form>
@endsection
