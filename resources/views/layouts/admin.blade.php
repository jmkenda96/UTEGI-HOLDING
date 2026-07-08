<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body style="background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif;">
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="p-3 text-white" style="width: 250px; height: 100vh; background: linear-gradient(180deg, #1a237e, #3949ab);">
            <h4 class="mb-4">Admin Panel</h4>
            <hr class="border-light">
            <a href="{{ route('images.index') }}" class="nav-link text-white">Manage Images</a>
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">Dashboard</a>
        </div>

        <!-- Main content -->
        <div class="flex-grow-1 p-4">
            @yield('content')
        </div>
    </div>
</body>
</html>
