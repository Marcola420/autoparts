@extends('layouts.app')

@section('title', 'Editar Tarefa')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-primary">Editar Tarefa</h1>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="bg-white p-4 rounded shadow-sm" style="max-width: 600px;">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
            <input type="text" id="titulo" name="titulo" class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo', $task->titulo) }}" required>
            @error('titulo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea id="descricao" name="descricao" rows="3" class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $task->descricao) }}</textarea>
            @error('descricao')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="prioridade" class="form-label">Prioridade <span class="text-danger">*</span></label>
            <select id="prioridade" name="prioridade" class="form-select @error('prioridade') is-invalid @enderror" required>
                <option value="baixa" {{ old('prioridade', $task->prioridade) == 'baixa' ? 'selected' : '' }}>Baixa</option>
                <option value="media" {{ old('prioridade', $task->prioridade) == 'media' ? 'selected' : '' }}>Média</option>
                <option value="alta" {{ old('prioridade', $task->prioridade) == 'alta' ? 'selected' : '' }}>Alta</option>
            </select>
            @error('prioridade')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="due_date" class="form-label">Data de Entrega</label>
            <input type="date" id="due_date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">
            @error('due_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="pendente" {{ old('status', $task->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                <option value="concluido" {{ old('status', $task->status) == 'concluido' ? 'selected' : '' }}>Concluído</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Atualizar Tarefa</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>
@endsection