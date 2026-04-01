@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2 class="title-primary mb-4">Produtos em Destaque</h2>

    <div class="row mb-5">
        @forelse ($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100 bg-dark text-light">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                    @else
                        <img src="https://via.placeholder.com/200x150?text=Sem+Imagem" class="card-img-top" alt="Sem imagem">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ Str::limit($product->description, 70) }}</p>
                        <p class="fw-bold">R$ {{ number_format($product->price, 2, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p>Nenhum produto em destaque.</p>
        @endforelse
    </div>

    <h2 class="title-secondary mb-4">Minhas Tarefas</h2>

    <div class="row">
        @forelse ($tasks as $task)
            <div class="col-md-6 mb-4">
                <div class="card p-3 bg-dark text-light">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-secondary text-uppercase">{{ ucfirst($task->status) }}</span>
                        <small>Entrega: {{ $task->due_date?->format('d/m/Y') ?? 'Sem data' }}</small>
                    </div>
                    <h5>{{ $task->titulo }}</h5>
                    <p>{{ $task->descricao }}</p>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Excluir</button>
                        </form>

                        @if($task->status !== 'concluido')
                            <form action="{{ route('tasks.concluir', $task->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success btn-sm">Concluir</button>
                            </form>
                        @else
                            <button class="btn btn-secondary btn-sm" disabled>Concluído</button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p>Você não possui tarefas cadastradas.</p>
        @endforelse
    </div>
@endsection