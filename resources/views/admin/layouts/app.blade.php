<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Админ-панель') - KinoTower</title>

    <style>
        :root {
            --winter-ice: #e8f4f8;
            --winter-sky: #d0e8f2;
            --winter-blue: #4a90e2;
            --winter-dark: #1e3a5f;
            --winter-deep: #0f2942;
            --snow-white: #ffffff;
            --frost-gray: #f0f5f9;
            --accent-red: #d62839;
            --accent-gold: #f4c430;
            --accent-silver: #c0c0c0;
            --text-dark: #1e3a5f;
            --text-muted: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #e8f4f8 0%, #d0e8f2 100%);
            color: var(--text-dark);
            position: relative;
            overflow-x: hidden;
        }

        /* Зимний фон со снежинками */
        @keyframes snowfall {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 0.8;
            }

            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }

        @keyframes snowfallSlow {
            0% {
                transform: translateY(0) rotate(0deg) translateX(0);
                opacity: 0;
            }

            10% {
                opacity: 0.6;
            }

            90% {
                opacity: 0.4;
            }

            100% {
                transform: translateY(100vh) rotate(360deg) translateX(20px);
                opacity: 0;
            }
        }

        /* Лёгкое мерцание для праздничной атмосферы */
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }

            100% {
                background-position: 1000px 0;
            }
        }

        @keyframes sparkle {

            0%,
            100% {
                opacity: 0;
                transform: scale(0);
            }

            50% {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Дополнительные снежинки - более плавные и ненавязчивые */
        .snowflakes {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }

        .snowflake {
            position: absolute;
            top: -10%;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1em;
            animation: snowfall linear infinite;
            text-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
        }

        /* Больше снежинок с разными параметрами для естественности */
        .snowflake:nth-child(1) {
            left: 5%;
            animation: snowfallSlow 18s infinite;
            animation-delay: 0s;
            font-size: 0.8em;
        }

        .snowflake:nth-child(2) {
            left: 15%;
            animation: snowfall 22s infinite;
            animation-delay: 2s;
            font-size: 0.6em;
        }

        .snowflake:nth-child(3) {
            left: 25%;
            animation: snowfallSlow 16s infinite;
            animation-delay: 4s;
            font-size: 1em;
        }

        .snowflake:nth-child(4) {
            left: 35%;
            animation: snowfall 20s infinite;
            animation-delay: 1s;
            font-size: 0.9em;
        }

        .snowflake:nth-child(5) {
            left: 45%;
            animation: snowfallSlow 24s infinite;
            animation-delay: 3s;
            font-size: 0.7em;
        }

        .snowflake:nth-child(6) {
            left: 55%;
            animation: snowfall 19s infinite;
            animation-delay: 5s;
            font-size: 1.1em;
        }

        .snowflake:nth-child(7) {
            left: 65%;
            animation: snowfallSlow 21s infinite;
            animation-delay: 0.5s;
            font-size: 0.85em;
        }

        .snowflake:nth-child(8) {
            left: 75%;
            animation: snowfall 17s infinite;
            animation-delay: 2.5s;
            font-size: 0.75em;
        }

        .snowflake:nth-child(9) {
            left: 85%;
            animation: snowfallSlow 23s infinite;
            animation-delay: 1.5s;
            font-size: 1.05em;
        }

        .snowflake:nth-child(10) {
            left: 92%;
            animation: snowfall 20s infinite;
            animation-delay: 4.5s;
            font-size: 0.65em;
        }

        .snowflake:nth-child(11) {
            left: 10%;
            animation: snowfall 25s infinite;
            animation-delay: 6s;
            font-size: 0.8em;
        }

        .snowflake:nth-child(12) {
            left: 70%;
            animation: snowfallSlow 22s infinite;
            animation-delay: 7s;
            font-size: 0.9em;
        }

        /* Sidebar - Зимний стиль */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 260px;
            background: linear-gradient(180deg, #1e3a5f 0%, #0f2942 100%);
            color: white;
            overflow-y: auto;
            transition: transform 0.3s ease;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(15, 41, 66, 0.3);
            backdrop-filter: blur(10px);
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(74, 144, 226, 0.1);
        }

        .sidebar-header h2 {
            font-size: 24px;
            font-weight: 700;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .sidebar-header p {
            font-size: 13px;
            opacity: 0.8;
            margin-top: 5px;
            color: #d0e8f2;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            display: block;
            padding: 12px 20px;
            color: #d0e8f2;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            position: relative;
        }

        .menu-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(90deg, rgba(74, 144, 226, 0.3), transparent);
            transition: width 0.3s ease;
        }

        .menu-item:hover::before {
            width: 100%;
        }

        .menu-item:hover {
            background: rgba(74, 144, 226, 0.2);
            border-left-color: var(--accent-gold);
            color: white;
            box-shadow: inset 0 0 20px rgba(74, 144, 226, 0.3);
        }

        .menu-item.active {
            background: linear-gradient(90deg, rgba(74, 144, 226, 0.3) 0%, transparent 100%);
            border-left-color: var(--accent-gold);
            color: white;
        }

        .menu-item.active::after {
            content: '❄';
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            opacity: 0.6;
            animation: sparkle 2s ease-in-out infinite;
        }

        .menu-item i {
            margin-right: 10px;
            width: 20px;
            display: inline-block;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
            transition: transform 0.3s ease;
        }

        .menu-item:hover i {
            transform: scale(1.2);
        }

        /* Header - Морозное стекло */
        .header {
            position: fixed;
            left: 260px;
            right: 0;
            top: 0;
            height: 70px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 20px rgba(74, 144, 226, 0.15);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 999;
            border-bottom: 1px solid rgba(74, 144, 226, 0.1);
        }

        .header-left h1 {
            font-size: 24px;
            color: var(--winter-dark);
            text-shadow: 0 2px 4px rgba(74, 144, 226, 0.1);
            font-weight: 700;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-dark);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--winter-blue) 0%, var(--winter-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(74, 144, 226, 0.3);
        }

        .logout-btn {
            padding: 8px 20px;
            background: linear-gradient(135deg, var(--accent-red) 0%, #b91c2c 100%);
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(214, 40, 57, 0.3);
            position: relative;
            overflow: hidden;
        }

        .logout-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .logout-btn:hover::before {
            left: 100%;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(214, 40, 57, 0.5), 0 0 20px rgba(214, 40, 57, 0.3);
            filter: brightness(1.1);
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            margin-top: 70px;
            padding: 30px;
            min-height: calc(100vh - 70px);
            position: relative;
            z-index: 10;
        }

        /* Cards - Морозный эффект с лёгким сиянием */
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(74, 144, 226, 0.12);
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid rgba(74, 144, 226, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(74, 144, 226, 0.03) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .card:hover {
            box-shadow: 0 12px 40px rgba(74, 144, 226, 0.18), 0 0 30px rgba(74, 144, 226, 0.1);
            transform: translateY(-2px);
        }

        .card:hover::before {
            opacity: 1;
        }

        .card-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(74, 144, 226, 0.1);
        }

        .card-header h3 {
            font-size: 20px;
            color: var(--winter-dark);
            font-weight: 700;
        }

        /* Stats Cards - Зимние акценты с праздничным сиянием */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(74, 144, 226, 0.15);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
            border: 1px solid rgba(74, 144, 226, 0.1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.5s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(74, 144, 226, 0.25), 0 0 30px rgba(74, 144, 226, 0.15);
        }

        .stat-card:hover::after {
            right: 150%;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
            position: relative;
            transition: all 0.3s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.2);
        }

        .stat-icon.purple {
            background: linear-gradient(135deg, var(--winter-blue) 0%, var(--winter-dark) 100%);
            color: white;
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #4facfe 0%, var(--winter-blue) 100%);
            color: white;
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, var(--accent-gold) 0%, #e5a712 100%);
            color: var(--winter-dark);
        }

        .stat-info h4 {
            font-size: 32px;
            font-weight: 700;
            color: var(--winter-dark);
            margin-bottom: 5px;
        }

        .stat-info p {
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Table - Зимний стиль */
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(74, 144, 226, 0.08);
        }

        .table th {
            background: linear-gradient(135deg, rgba(74, 144, 226, 0.08) 0%, rgba(208, 232, 242, 0.3) 100%);
            font-weight: 600;
            color: var(--winter-dark);
            font-size: 14px;
        }

        .table td {
            font-size: 14px;
            color: var(--text-muted);
        }

        .table tr:hover {
            background: rgba(74, 144, 226, 0.05);
            transition: background 0.2s ease;
        }

        /* Buttons - Зимние акценты с праздничным сиянием */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--winter-blue) 0%, var(--winter-dark) 100%);
            color: white;
            box-shadow: 0 4px 16px rgba(74, 144, 226, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(74, 144, 226, 0.5), 0 0 20px rgba(74, 144, 226, 0.3);
            filter: brightness(1.1);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.5), 0 0 20px rgba(16, 185, 129, 0.3);
            filter: brightness(1.1);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--accent-red) 0%, #b91c2c 100%);
            color: white;
            box-shadow: 0 4px 16px rgba(214, 40, 57, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(214, 40, 57, 0.5), 0 0 20px rgba(214, 40, 57, 0.3);
            filter: brightness(1.1);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        /* Лёгкие искры при наведении на кнопки */
        .btn-primary::after,
        .btn-success::after,
        .btn-danger::after {
            content: '✨';
            position: absolute;
            top: 50%;
            right: -30px;
            transform: translateY(-50%);
            opacity: 0;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover::after,
        .btn-success:hover::after,
        .btn-danger:hover::after {
            right: 10px;
            opacity: 1;
            animation: sparkle 1.5s ease-in-out infinite;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-260px);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .header {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Alerts - Морозный эффект */
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .alert-success {
            background: rgba(209, 250, 229, 0.9);
            color: #047857;
            border-color: rgba(16, 185, 129, 0.3);
        }

        .alert-danger {
            background: rgba(254, 226, 226, 0.9);
            color: #b91c2c;
            border-color: rgba(214, 40, 57, 0.3);
        }

        .alert-info {
            background: rgba(224, 242, 254, 0.9);
            color: #0c5460;
            border-color: rgba(74, 144, 226, 0.3);
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Снежинки для атмосферы -->
    <div class="snowflakes" aria-hidden="true">
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
        <div class="snowflake">❄</div>
    </div>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>❄️ KinoTower</h2>
            <p>Зимняя админ-панель</p>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ url('/admin') }}" class="menu-item {{ request()->is('admin') ? 'active' : '' }}">
                <i>📊</i> Главная
            </a>
            <a href="{{ url('/admin/films') }}" class="menu-item {{ request()->is('admin/films*') ? 'active' : '' }}">
                <i>🎥</i> Фильмы
            </a>
            <a href="{{ url('/admin/categories') }}" class="menu-item {{ request()->is('admin/categories*') ? 'active' : '' }}">
                <i>📁</i> Категории
            </a>
            <a href="{{ url('/admin/countries') }}" class="menu-item {{ request()->is('admin/countries*') ? 'active' : '' }}">
                <i>🌍</i> Страны
            </a>
            <a href="{{ url('/admin/users') }}" class="menu-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                <i>👥</i> Пользователи
            </a>
            <a href="{{ url('/admin/reviews') }}" class="menu-item {{ request()->is('admin/reviews*') ? 'active' : '' }}">
                <i>💬</i> Отзывы
            </a>
            <a href="{{ url('/admin/ratings') }}" class="menu-item {{ request()->is('admin/ratings*') ? 'active' : '' }}">
                <i>⭐</i> Рейтинги
            </a>
        </nav>
    </aside>

    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <h1>@yield('page-title', 'Главная')</h1>
        </div>
        <div class="header-right">
            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth('admin')->user()->email ?? 'A', 0, 1)) }}
                </div>
                <span>{{ auth('admin')->user()->name ?? auth('admin')->user()->email }}</span>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Выход</button>
            </form>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>

</html>