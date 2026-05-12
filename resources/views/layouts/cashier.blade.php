<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashier POS - POS System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f0f1a;
            color: #ffffff;
            min-height: 100vh;
            touch-action: manipulation;
        }

        .header {
            background-color: #1a1a2e;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .main-content {
            background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 100%);
            min-height: calc(100vh - 80px);
            padding: 1.5rem;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .btn-cashier {
            background: linear-gradient(135deg, #00d4ff, #0099cc);
            border: none;
            border-radius: 12px;
            padding: 1rem;
            margin: 0.5rem;
            color: white;
            font-size: 1.1rem;
            font-weight: 500;
            transition: all 0.2s ease;
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-cashier:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 212, 255, 0.3);
            text-decoration: none;
            color: white;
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

        .product-card {
            cursor: pointer;
            min-height: 120px;
        }

        .cart-sidebar {
            max-height: 80vh;
            overflow-y: auto;
        }

        .btn-checkout {
            background: linear-gradient(135deg, #6c63ff, #5a52ee);
            border: none;
            color: white;
        }

        .btn-checkout:hover {
            background: linear-gradient(135deg, #5a52ee, #6c63ff);
        }

        .cashier-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background: #00d4ff;
            color: #0f0f1a;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0" style="font-size:1.3rem;">Cashier POS</h4>
            <small style="color:rgba(255,255,255,0.8);">Welcome, {{ Auth::user()->name }}</small>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('scripts')
</body>

</html>
