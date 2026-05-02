<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::latest()->paginate(10);
        $categories = ['General', 'Work', 'Personal', 'Study', 'Health'];
        return view('tasks.index', compact('tasks', 'categories'));
    }

    public function create()
    {
        $categories = ['General', 'Work', 'Personal', 'Study', 'Health'];
        return view('tasks.create', compact('categories'));
    }

   public function store(Request $request)
{
    $request->validate([
        'title' => 'required|min:3|max:255',
        'description' => 'nullable|max:1000',
        'category' => 'required',
        'due_date' => 'nullable|date'
    ]);

    // Instead of $request->all(), specify exactly what to create
    Task::create([
        'title' => $request->title,
        'description' => $request->description,
        'category' => $request->category,
        'due_date' => $request->due_date,
        'is_completed' => false  // Default value
    ]);
    
    return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
}
    public function edit(Task $task)
    {
        $categories = ['General', 'Work', 'Personal', 'Study', 'Health'];
        return view('tasks.edit', compact('task', 'categories'));
    }

   public function update(Request $request, Task $task)
{
    $request->validate([
        'title' => 'required|min:3|max:255',
        'description' => 'nullable|max:1000',
        'category' => 'required',
        'due_date' => 'nullable|date'
    ]);

    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'category' => $request->category,
        'due_date' => $request->due_date
    ]);
    
    return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
}

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }

    public function toggleComplete(Task $task)
    {
        $task->is_completed = !$task->is_completed;
        $task->save();
        
        $status = $task->is_completed ? 'marked as complete' : 'marked as incomplete';
        return redirect()->route('tasks.index')->with('success', "Task {$status}!");
    }

    public function search(Request $request)
    {
        $search = $request->get('search');
        $tasks = Task::where('title', 'like', "%{$search}%")
                     ->orWhere('description', 'like', "%{$search}%")
                     ->paginate(10);
        $categories = ['General', 'Work', 'Personal', 'Study', 'Health'];
        
        return view('tasks.index', compact('tasks', 'categories', 'search'));
    }
}