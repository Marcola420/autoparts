@extends('layouts.app')

@section('title', 'Minhas Tarefas')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-primary">Minhas Tarefas</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-success">Nova Tarefa</a>
    </div>

    @if($tasks->count())
        <div class="row">
            @foreach ($tasks as $task)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $task->titulo }}</h5>
                        <p class="card-text flex-grow-1">{{ $task->descricao }}</p>

                        <span class="badge 
                            @if($task->status === 'pendente') bg-secondary
                            @elseif($task->status === 'concluido') bg-success
                            @else bg-warning
                            @endif mb-2">
                            {{ ucfirst($task->status) }}
                        </span>

                        <p><strong>Entrega:</strong> {{ $task->due_date ? date('d/m/Y', strtotime($task->due_date)) : 'Não definida' }}</p>

                        <div class="mt-auto d-flex justify-content-between">
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning btn-sm">Editar</a>

                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                            </form>

                            @if($task->status !== 'concluido')
                            <form action="{{ route('tasks.concluir', $task->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Concluir</button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">Você ainda não tem tarefas cadastradas.</p>
    @endif
</div>
@endsection