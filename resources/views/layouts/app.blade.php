<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'MyFin')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- INLINE CSS -->
    <style>
        body {
            background-color: #f4f6f9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #0d6efd, #084298);
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 15px;
            color: #fff;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .sidebar a {
            display: block;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
            transform: translateX(5px);
        }

        .sidebar a.active {
            background: rgba(255,255,255,0.25);
            font-weight: 600;
            color: #fff;
        }

        /* CONTENT */
        .content {
            margin-left: 240px;
            padding: 30px;
            min-height: 100vh;
            animation: fadeIn 0.4s ease;
        }

        /* ANIMATION */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* LOGOUT BUTTON */
        .logout-btn {
            background: rgba(255,255,255,0.15);
            border: none;
            color: #fff;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>MyFin💰</h4>

    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    <a href="{{ route('incomes.index') }}"
       class="{{ request()->routeIs('incomes.*') ? 'active' : '' }}">
        Income
    </a>

    <a href="{{ route('expenses.index') }}"
       class="{{ request()->routeIs('expenses.*') ? 'active' : '' }}">
        Expense
    </a>

    <a href="{{ route('categories.index') }}"
       class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
        Category
    </a>

    <hr class="border-light opacity-25">

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="logout-btn">Logout</button>
    </form>
</div>

<!-- CONTENT -->
<div class="content">
    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
