@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create New Task</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label for="title">Task Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
<div>
    <label for="estimate_hours">Estimate Hours:</label>
    <input type="number" name="estimate_hours" id="estimate_hours" class="form-control">
</div>


        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection
