<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // Lista todas as tarefas do usuário logado
    public function index()
    {
        $tasks = auth()->user()->tasks()->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    // Exibe o formulário para criar uma nova tarefa
    public function create()
    {
        return view('tasks.create');
    }

    // Salva a nova tarefa no banco
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'prioridade' => 'required|in:baixa,media,alta',
            'due_date' => 'nullable|date',
            'status' => 'nullable|in:pendente,concluido',
        ]);

        Task::create([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'prioridade' => $request->prioridade,
            'due_date' => $request->due_date,
            'status' => $request->status ?? 'pendente',
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('tasks.index')->with('success', 'Tarefa criada com sucesso!');
    }

    // Exibe o formulário para editar uma tarefa existente
    public function edit(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Acesso negado');
        }

        return view('tasks.edit', compact('task'));
    }

    // Atualiza a tarefa no banco
    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Acesso negado');
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'prioridade' => 'required|in:baixa,media,alta',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pendente,concluido',
        ]);

        $task->update([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'prioridade' => $request->prioridade,
            'due_date' => $request->due_date,
            'status' => $request->status,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Tarefa atualizada com sucesso!');
    }

    // Exclui uma tarefa
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Acesso negado');
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tarefa excluída com sucesso!');
    }

    // Marca tarefa como concluída
    public function concluir(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Acesso negado');
        }

        $task->update(['status' => 'concluido']);

        return redirect()->route('tasks.index')->with('success', 'Tarefa concluída!');
    }
}