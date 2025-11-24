<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Show all tasks
    public function index()
    {
        $tasks = Task::where('user_id', auth()->id())->get(); // Get tasks for the logged-in user
        return view('tasks.index', compact('tasks'));
    }

    // Show the create task form
    public function create()
    {
        return view('tasks.create');
    }

    // Store a new task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'estimate_hours' => 'nullable|integer|min:0',
        ]);

        Task::create([
            'title' => $request->title,
            'estimate_hours' => $request->estimate_hours,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('tasks.index');
    }

    // Show the edit task form
    public function edit(Task $task)
    {
        if ($task->user_id != auth()->id()) {
            abort(403); // Deny access if task does not belong to user
        }

        return view('tasks.edit', compact('task'));
    }

    // Update a task
    public function update(Request $request, Task $task)
    {
        if ($task->user_id != auth()->id()) {
            abort(403); // Deny access if task does not belong to user
        }

        $request->validate([
            'title' => 'required|max:255',
            'estimate_hours' => 'nullable|integer|min:0',
        ]);

        $task->update([
            'title' => $request->title,
            'estimate_hours' => $request->estimate_hours,
        ]);

        return redirect()->route('tasks.index');
    }

    // Delete a task
    public function destroy(Task $task)
    {
        if ($task->user_id != auth()->id()) {
            abort(403); // Deny access if task does not belong to user
        }

        $task->delete();

        return redirect()->route('tasks.index');
    }
}
