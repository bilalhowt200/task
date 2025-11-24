<!-- resources/views/welcome.blade.php -->
@extends('layouts.app')

@section('content')
    <div class="container center-container">
        <h1>hello ,welcome in apps tasks🎉</h1>
        <p>you can create task by bellow button.</p>
        <a href="{{ route('tasks.index') }}" class="blue-button">Go to your task</a>
        
    </div>
@endsection
