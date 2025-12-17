<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админ-панель - KinoTower</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #e8f4f8 0%, #4a90e2 50%, #1e3a5f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        /* Снежинки */
        .snowflakes {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 1;
        }
        
        .snowflake {
            position: absolute;
            top: -10%;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.5em;
            animation: snowfall linear infinite;
        }
        
        @keyframes snowfall {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 0.5;
            }
            100% {
                transform: translateY(110vh) rotate(360deg);
                opacity: 0;
            }
        }
        
        @keyframes snowfallSlow {
            0% {
                transform: translateY(0) rotate(0deg) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 0.7;
            }
            90% {
                opacity: 0.4;
            }
            100% {
                transform: translateY(110vh) rotate(360deg) translateX(30px);
                opacity: 0;
            }
        }
        
        @keyframes shimmer {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }
        
        @keyframes sparkle {
            0%, 100% {
                opacity: 0;
                transform: scale(0);
            }
            50% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .snowflake:nth-child(1) { left: 5%; animation: snowfallSlow 18s infinite; font-size: 0.8em; }
        .snowflake:nth-child(2) { left: 15%; animation: snowfall 22s infinite; animation-delay: 2s; font-size: 0.6em; }
        .snowflake:nth-child(3) { left: 25%; animation: snowfallSlow 16s infinite; animation-delay: 4s; font-size: 1em; }
        .snowflake:nth-child(4) { left: 35%; animation: snowfall 20s infinite; animation-delay: 1s; font-size: 0.9em; }
        .snowflake:nth-child(5) { left: 45%; animation: snowfallSlow 24s infinite; animation-delay: 3s; font-size: 0.7em; }
        .snowflake:nth-child(6) { left: 55%; animation: snowfall 19s infinite; animation-delay: 5s; font-size: 1.1em; }
        .snowflake:nth-child(7) { left: 65%; animation: snowfallSlow 21s infinite; animation-delay: 0.5s; font-size: 0.85em; }
        .snowflake:nth-child(8) { left: 75%; animation: snowfall 17s infinite; animation-delay: 2.5s; font-size: 0.75em; }
        .snowflake:nth-child(9) { left: 85%; animation: snowfallSlow 23s infinite; animation-delay: 1.5s; font-size: 1.05em; }
        .snowflake:nth-child(10) { left: 92%; animation: snowfall 20s infinite; animation-delay: 4.5s; font-size: 0.65em; }
        .snowflake:nth-child(11) { left: 10%; animation: snowfall 25s infinite; animation-delay: 6s; font-size: 0.8em; }
        .snowflake:nth-child(12) { left: 70%; animation: snowfallSlow 22s infinite; animation-delay: 7s; font-size: 0.9em; }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(30, 58, 95, 0.3), 0 0 40px rgba(74, 144, 226, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 10;
            border: 1px solid rgba(74, 144, 226, 0.2);
            overflow: hidden;
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(74, 144, 226, 0.05) 0%, transparent 70%);
            animation: shimmer 3s ease-in-out infinite;
        }
        h1 {
            color: #1e3a5f;
            margin-bottom: 10px;
            font-size: 32px;
            text-align: center;
        }
        h1::before {
            content: '❄️ ';
        }
        h1::after {
            content: ' ❄️';
        }
        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
            font-size: 14px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #1e3a5f;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px;
            border: 2px solid rgba(74, 144, 226, 0.2);
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #4a90e2;
            box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.15);
            background: white;
        }
        .error {
            color: #d62839;
            font-size: 13px;
            margin-top: 5px;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .checkbox-group input[type="checkbox"] {
            margin-right: 8px;
            accent-color: #4a90e2;
            width: 18px;
            height: 18px;
        }
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4a90e2 0%, #1e3a5f 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 24px rgba(74, 144, 226, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }
        
        button::after {
            content: '✨';
            position: absolute;
            top: 50%;
            right: -30px;
            transform: translateY(-50%);
            opacity: 0;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        button:hover::before {
            left: 100%;
        }
        
        button:hover::after {
            right: 20px;
            opacity: 1;
            animation: sparkle 1.5s ease-in-out infinite;
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(74, 144, 226, 0.5), 0 0 30px rgba(74, 144, 226, 0.3);
            filter: brightness(1.1);
        }
        button:active {
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <!-- Снежинки -->
    <div class="snowflakes">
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
    
    <div class="login-container">
        <h1>KinoTower</h1>
        <p class="subtitle">Зимняя админ-панель</p>
        
        @if ($errors->any())
            <div style="background: rgba(254, 226, 226, 0.9); color: #d62839; padding: 15px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; border: 1px solid rgba(214, 40, 57, 0.2);">
                <ul style="margin-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            
            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                    placeholder="admin@kinotower.com"
                >
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    placeholder="Введите пароль"
                >
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin: 0; font-weight: normal;">Запомнить меня</label>
            </div>

            <button type="submit">Войти</button>
        </form>
    </div>
</body>
</html>

