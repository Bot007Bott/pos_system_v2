<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - POS System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f0f1a;
            color: #ffffff;
            min-height: 100vh;
        }

        .sidebar {
            background-color: #1a1a2e;
            min-height: 100vh;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }

        .main-content {
            background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 100%);
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand h4 {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 0.25rem;
        }

        .sidebar-brand small {
            color: rgba(255, 255, 255, 0.5);
            /* subtitle */
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .sidebar-menu a {
            color: rgba(255, 255, 255, 1);
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            display: block;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-menu a.active {
            color: #6c63ff;
            /* highlight active link */
            background: rgba(255, 255, 255, 0.05);
        }

        .btn-logout {
            background: linear-gradient(135deg, #6c63ff, #5a52ee);
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 99, 255, 0.3);
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #ffffff;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .table th,
        .table td {
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #6c63ff;
            color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-select {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        .form-select option {
            background-color: #1a1a2e;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="sidebar-brand">
                    <h4 class="mb-0">POS System</h4>
                    <small style="color:rgba(255,255,255,0.6);">Admin Panel</small>
                </div>
                <nav class="sidebar-menu">
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i
                            class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                    <a href="{{ route('admin.products.index') }}"
                        class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i
                            class="bi bi-box-seam me-2"></i>Products</a>
                    <a href="{{ route('admin.categories.index') }}"
                        class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i
                            class="bi bi-tags me-2"></i>Categories</a>
                    <a href="{{ route('admin.suppliers.index') }}"
                        class="{{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}"><i
                            class="bi bi-truck me-2"></i>Suppliers</a>
                    <a href="{{ route('admin.sales') }}"
                        class="{{ request()->routeIs('admin.sales') ? 'active' : '' }}"><i
                            class="bi bi-receipt me-2"></i>Sales</a>
                    <a href="{{ route('admin.reports') }}"
                        class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}"><i
                            class="bi bi-bar-chart-line me-2"></i>Reports</a>
                    <a href="{{ route('admin.users.index') }}"
                        class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i
                            class="bi bi-people me-2"></i>Users</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">@yield('page_title', 'Admin Dashboard')</h1>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                </div>
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->

</body>

</html>
