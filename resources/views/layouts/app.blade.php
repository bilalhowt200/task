<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet"> 
</head>
<body>

    <div class="page-center">
        <div class="btn-group-custom">
            <a href="{{ url('/') }}" class="btn btn-primary">Home</a>
            <a href="{{ url('/tasks') }}" class="btn btn-success">Tasks</a>
            <a href="{{ route('register') }}" class="btn btn-warning">Register</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger">Sign Out</button>
            </form>
        </div>
    </div>
    


    @yield('content')
</body>
</html>
