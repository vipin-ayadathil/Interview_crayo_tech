<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Laravel Form Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f5f5f5; }
        .sidebar { background: #343a40; color: white; min-height: 100vh; padding: 20px 0; position: fixed; width: 250px; }
        .sidebar a { color: #ccc; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover { background: #495057; color: white; }
        .sidebar a.active { background: #0d6efd; color: white; }
        .main-content { margin-left: 250px; padding: 20px; }
        .navbar-brand { margin-left: 20px; }
        .top-nav { background: white; border-bottom: 1px solid #dee2e6; padding: 15px 20px; }
    </style>
    @yield('styles')
</head>
<body>
    <div class="sidebar">
        <h4 class="px-3 mb-4">Admin Panel</h4>
        <a href="{{ route('admin.dashboard') }}" class="@route_active('admin.dashboard')">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('admin.forms.index') }}" class="@route_active('admin.forms.*')">
            <i class="bi bi-clipboard-check"></i> Forms
        </a>
        <a href="{{ route('admin.submissions.index') }}" class="@route_active('admin.submissions.*')">
            <i class="bi bi-inbox"></i> Submissions
        </a>
        <a href="{{ route('admin.users.index') }}" class="@route_active('admin.users.*')">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="{{ route('admin.import.index') }}" class="@route_active('admin.import.*')">
            <i class="bi bi-upload"></i> Import
        </a>
        <a href="{{ route('admin.export.index') }}" class="@route_active('admin.export.*')">
            <i class="bi bi-download"></i> Export
        </a>
        <hr class="mx-3" style="border-color: #495057;">
        <a href="{{ route('dashboard') }}">
            <i class="bi bi-house"></i> Home
        </a>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-link text-light w-100 text-start" style="padding: 10px 20px;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

    <div class="main-content">
        <div class="top-nav mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5>@yield('page_title', 'Dashboard')</h5>
                <span class="text-muted">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
