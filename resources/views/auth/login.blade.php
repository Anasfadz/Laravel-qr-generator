<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - QR Aura Admin</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root {
            --bg-base: #0b0f19;
            --bg-surface: #131b2e;
            --bg-surface-hover: #1c2742;
            --border-color: #223152;
            --border-hover: #314675;
            --color-primary: #6366f1;
            --color-secondary: #a855f7;
            --color-danger: #ef4444;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --font-display: 'Outfit', 'Inter', sans-serif;
            --font-sans: 'Inter', sans-serif;
            --glow-color: rgba(99, 102, 241, 0.15);
            --transition-speed: 0.25s;
        }

        [data-theme="light"] {
            --bg-base: #f8fafc;
            --bg-surface: #ffffff;
            --bg-surface-hover: #f1f5f9;
            --border-color: #e2e8f0;
            --border-hover: #cbd5e1;
            --color-primary: #4f46e5;
            --color-secondary: #9333ea;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --glow-color: rgba(79, 70, 229, 0.08);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-base);
            color: var(--text-main);
            font-family: var(--font-sans);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: background-color var(--transition-speed) ease, color var(--transition-speed) ease;
            overflow: hidden;
            position: relative;
            padding: 1.5rem;
        }

        /* Ambient glows */
        .ambient-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, rgba(168, 85, 247, 0.05) 50%, rgba(0,0,0,0) 70%);
            z-index: 0;
            pointer-events: none;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 440px;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 28px;
            padding: 3rem 2.5rem;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            transition: border-color var(--transition-speed) ease;
        }

        .login-container:hover {
            border-color: var(--border-hover);
        }

        .logo-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2.5rem;
            gap: 0.75rem;
            text-align: center;
        }

        .logo-icon {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: white;
            padding: 0.75rem;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px var(--glow-color);
            transform: scale(1.1);
        }

        .logo-text {
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(to right, var(--text-main), var(--text-muted));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-top: 0.25rem;
        }

        .logo-subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 1.25rem;
            color: var(--text-muted);
            pointer-events: none;
            transition: color var(--transition-speed) ease;
        }

        .text-input {
            width: 100%;
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 1.1rem 1.25rem 1.1rem 3.25rem;
            color: var(--text-main);
            font-family: var(--font-sans);
            font-size: 1rem;
            transition: all var(--transition-speed) ease;
        }

        .text-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px var(--glow-color);
        }

        .text-input:focus + .input-icon {
            color: var(--color-primary);
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            user-select: none;
            color: var(--text-muted);
        }

        .checkbox-container input {
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1.1rem;
            border-radius: 14px;
            font-family: var(--font-sans);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            border: none;
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: white;
            box-shadow: 0 4px 15px var(--glow-color);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* Error messages box */
        .error-box {
            background-color: rgba(239, 68, 68, 0.1);
            border: 1px solid var(--color-danger);
            border-radius: 14px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            color: #fca5a5;
            font-size: 0.9rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }

        [data-theme="light"] .error-box {
            background-color: rgba(239, 68, 68, 0.05);
            color: var(--color-danger);
        }

        .error-icon {
            flex-shrink: 0;
            color: var(--color-danger);
            margin-top: 0.1rem;
        }

        .error-list {
            list-style: none;
        }

        /* Floating theme toggle */
        .theme-toggle-floating {
            position: absolute;
            top: 2rem;
            right: 2rem;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.75rem;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all var(--transition-speed) ease;
            z-index: 20;
        }

        .theme-toggle-floating:hover {
            border-color: var(--border-hover);
            transform: scale(1.05);
        }

        /* Spinner for loading state */
        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            display: none;
        }

        .btn-submit.loading .spinner {
            display: inline-block;
        }

        .btn-submit.loading .btn-text {
            display: none;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="ambient-glow"></div>

    <button class="theme-toggle-floating" id="themeToggle" title="Toggle Theme">
        <i data-lucide="sun" id="themeIcon"></i>
    </button>

    <div class="login-container">
        <div class="logo-header">
            <div class="logo-icon">
                <i data-lucide="qr-code" size="32"></i>
            </div>
            <span class="logo-text">QR Aura</span>
            <span class="logo-subtitle">Please sign in to access the administrator panel</span>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <i data-lucide="alert-circle" class="error-icon" size="18"></i>
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/login" method="POST" id="loginForm" onsubmit="onSubmitForm(event)">
            @csrf
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" class="text-input" placeholder="admin@admin.com" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    <i data-lucide="mail" class="input-icon" size="18"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" class="text-input" placeholder="••••••••" required autocomplete="current-password">
                    <i data-lucide="lock" class="input-icon" size="18"></i>
                </div>
            </div>

            <div class="remember-forgot">
                <label class="checkbox-container">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="btn-submit" id="btnSubmit">
                <div class="spinner"></div>
                <span class="btn-text">Sign In</span>
            </button>
        </form>
    </div>

    <script>
        // Init Lucide Icons
        lucide.createIcons();

        function onSubmitForm(event) {
            const btn = document.getElementById('btnSubmit');
            btn.classList.add('loading');
            btn.style.pointerEvents = 'none';
        }

        // Theme management
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        
        // Load saved theme
        const currentTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', currentTheme);
        updateThemeIcon(currentTheme);

        themeToggle.addEventListener('click', () => {
            let theme = document.documentElement.getAttribute('data-theme');
            let newTheme = theme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });

        function updateThemeIcon(theme) {
            if (theme === 'dark') {
                themeIcon.setAttribute('data-lucide', 'sun');
            } else {
                themeIcon.setAttribute('data-lucide', 'moon');
            }
            lucide.createIcons();
        }
    </script>
</body>
</html>
