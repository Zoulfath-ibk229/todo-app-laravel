<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = auth()->user()->tasks()->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);

        auth()->user()->tasks()->create($request->only(['title', 'description']));

        return redirect('/tasks')->with('success', 'Tâche ajoutée !');
    }

    public function edit(Task $task)
    {
        // Vérification manuelle (au lieu de Policy)
        if ($task->user_id !== auth()->id()) abort(403);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
  {
    if ($task->user_id !== auth()->id()) {
        abort(403);
    }

    // Cas 1 : cochage/décochage via AJAX
    if ($request->has('completed')) {
        $task->update(['completed' => $request->boolean('completed')]);
        
        // Réponse pour AJAX (cochage)
        if ($request->expectsJson() || $request->wantsJson())
            return response()->json(['success' => true]);
    }

    // Cas 2 : édition complète via le formulaire (titre + description)
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

    $task->update([
        'title'       => $request->title,
        'description' => $request->description ?? '',
    ]);

    // Réponse pour le formulaire classique → redirection + message
    return redirect()->route('tasks.index')->with('success', 'Tâche modifiée avec succès !');
    }

    public function destroy(Task $task)
    {
        // Vérification manuelle (c’est cette ligne qui bloquait)
        if ($task->user_id !== auth()->id()) abort(403);

        $task->delete();

        return back()->with('success', 'Tâche supprimée !');
    }

    public function bulkDestroy(Request $request)
{
    $request->validate([
        'ids' => 'required|array',
        'ids.*' => 'exists:tasks,id'
    ]);

    Task::whereIn('id', $request->ids)
        ->where('user_id', auth()->id())
        ->delete();

    return back()->with('success', 'Tâches supprimées avec succès !');
}
}