@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="text-white mb-4">Produtos da Loja de Autopeças</h1>

    <a href="{{ route('products.create') }}" class="btn btn-success mb-3">Adicionar Produto</a>

    <div class="row">
        @forelse($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card bg-dark text-white h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ $product->description ?? 'Sem descrição' }}</p>
                        <p class="card-text"><strong>Preço:</strong> R$ {{ number_format($product->price, 2, ',', '.') }}</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between bg-secondary">
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary btn-sm">Editar</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Deseja realmente excluir?')">Excluir</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-white">Nenhum produto cadastrado ainda.</p>
        @endforelse
    </div>
</div>
@endsection