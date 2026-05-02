@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">My Tasks</h1>

        <!-- Search -->
        <form action="{{ route('tasks.search') }}" method="GET" class="mb-6">
            <div class="flex gap-2">
                <input type="text" name="search" placeholder="Search tasks..." 
                       value="{{ $search ?? '' }}"
                       class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                <button type="submit" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
                @if(isset($search))
                    <a href="{{ route('home') }}" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg transition">
                        <i class="fas fa-times mr-2"></i>Clear
                    </a>
                @endif
            </div>
        </form>

        <!-- Task List -->
        @if($tasks->count() > 0)
            <div class="space-y-4">
                @foreach($tasks as $task)
                    <div class="border rounded-lg p-4 hover:shadow-md transition {{ $task->is_completed ? 'bg-gray-50' : 'bg-white' }}">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3">
                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="focus:outline-none">
                                            @if($task->is_completed)
                                                <i class="fas fa-check-circle text-green-500 text-2xl hover:text-green-600"></i>
                                            @else
                                                <i class="far fa-circle text-gray-400 text-2xl hover:text-green-500"></i>
                                            @endif
                                        </button>
                                    </form>
                                    
                                    <div>
                                        <h3 class="text-lg font-semibold {{ $task->is_completed ? 'line-through text-gray-500' : 'text-gray-800' }}">
                                            {{ $task->title }}
                                        </h3>
                                        
                                        @if($task->description)
                                            <p class="text-gray-600 mt-1">{{ $task->description }}</p>
                                        @endif
                                        
                                        <div class="flex gap-4 mt-2">
                                            <span class="text-sm text-gray-500">
                                                <i class="fas fa-tag mr-1"></i>{{ $task->category }}
                                            </span>
                                            @if($task->due_date)
                                                <span class="text-sm text-gray-500">
                                                    <i class="fas fa-calendar mr-1"></i>{{ date('M d, Y', strtotime($task->due_date)) }}
                                                </span>
                                            @endif
                                            <span class="text-sm text-gray-500">
                                                <i class="fas fa-clock mr-1"></i>{{ $task->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex gap-2">
                                <a href="{{ route('tasks.edit', $task) }}" 
                                   class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-edit text-lg"></i>
                                </a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700" 
                                            onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-6">
                {{ $tasks->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-tasks text-gray-400 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No tasks found</h3>
                <p class="text-gray-500 mb-4">Get started by creating your first task!</p>
                <a href="{{ route('tasks.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg inline-block">
                    <i class="fas fa-plus mr-2"></i>Create Task
                </a>
            </div>
        @endif
    </div>
@endsection