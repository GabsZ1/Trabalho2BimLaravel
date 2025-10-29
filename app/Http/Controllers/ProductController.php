<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        $products = Produto::get();
        return view('products.index', [
            'products' => $products
        ]);
    }

    public function show(int $id){
        $product = Produto::find($id);

        return view('products.show', [
            'product' => $product
        ]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $dados = $request->except('_token');

        Produto::create($dados);

        return redirect('/products');
    }

    public function edit(int $id)
    {
        $product = Produto::find($id);

        return view('products.edit', [
            'product' => $product
        ]);
    }
}
