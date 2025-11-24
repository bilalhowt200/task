
@extends('layouts.app')

@section('content')

<h1 style="background-color: #16a34a; color: white; padding: 10px; display: inline-block;">    Your Tasks  </h1>  

<br>


    <a href="{{ route('tasks.create') }}" class="blue-button">Create a new task</a>
    <ul>
        @foreach ($tasks as $task)
          <li>
                {{ $task->title }} - Estimate Hours: {{ $task->estimate_hours ?? 'Not set' }}
                <a href="{{ route('tasks.edit', $task) }}" class="blue-button">Edit</a>

 
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="blue-button">
                        DELETE
                    </button>
                                    </form>
            </li>
        @endforeach
    </ul>
@endsection
