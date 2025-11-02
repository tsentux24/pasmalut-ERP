<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasmalut ERP - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #007bff;
            --primary-light: #e6f2ff;
            --secondary: #6c757d;
            --light: #f8f9fa;
            --white: #ffffff;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --border-radius: 16px;
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 15px 40px rgba(0, 0, 0, 0.12);
            --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            --gradient-primary: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            --gradient-success: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            --gradient-warning: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            --gradient-danger: linear-gradient(135deg, #dc3545 0%, #c82333 100%);

            /* Dark mode variables */
            --bg-dark: #1a1a2e;
            --card-dark: #16213e;
            --text-dark: #e0e0e0;
            --text-muted-dark: #a0a0a0;
            --border-dark: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            transition: background 0.5s ease, color 0.5s ease;
            position: relative;
            overflow: hidden;
        }
		.error-message {
            color: #ef4444;
            font-size: 14px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        body.dark-mode {
            background: linear-gradient(135deg, var(--bg-dark) 0%, #0f3460 100%);
            color: var(--text-dark);
        }

        /* Background Elements */
        .background-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.1;
        }

        .chart-silhouette {
            position: absolute;
            background: var(--primary);
            border-radius: 8px;
        }

        .chart-1 {
            width: 200px;
            height: 120px;
            top: 10%;
            left: 5%;
            clip-path: polygon(0% 100%, 10% 60%, 20% 80%, 30% 40%, 40% 70%, 50% 30%, 60% 50%, 70% 20%, 80% 40%, 90% 10%, 100% 30%, 100% 100%);
        }

        .chart-2 {
            width: 150px;
            height: 100px;
            bottom: 15%;
            right: 8%;
            clip-path: polygon(0% 100%, 20% 40%, 40% 80%, 60% 20%, 80% 60%, 100% 10%, 100% 100%);
        }

        .progress-silhouette {
            position: absolute;
            background: var(--primary);
            border-radius: 10px;
            height: 10px;
        }

        .progress-1 {
            width: 180px;
            top: 25%;
            right: 15%;
        }

        .progress-2 {
            width: 220px;
            bottom: 25%;
            left: 10%;
        }

        .progress-bar-fill {
            position: absolute;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 10px;
            height: 100%;
            animation: progressFill 3s ease-in-out infinite alternate;
        }

        .progress-1 .progress-bar-fill {
            width: 65%;
        }

        .progress-2 .progress-bar-fill {
            width: 80%;
        }

        .graph-silhouette {
            position: absolute;
            background: var(--primary);
            border-radius: 8px;
        }

        .graph-1 {
            width: 180px;
            height: 100px;
            top: 40%;
            left: 8%;
            clip-path: polygon(0% 100%, 10% 70%, 20% 90%, 30% 50%, 40% 80%, 50% 40%, 60% 70%, 70% 30%, 80% 60%, 90% 20%, 100% 50%, 100% 100%);
        }

        body.dark-mode .chart-silhouette,
        body.dark-mode .progress-silhouette,
        body.dark-mode .graph-silhouette {
            background: #0071E9;
            opacity: 0.15;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 1000px;
            min-height: 600px;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-hover);
            background: var(--white);
            transition: transform 0.5s ease, box-shadow 0.5s ease;
            animation: containerSlideIn 0.8s ease-out;
            position: relative;
            z-index: 1;
        }

        body.dark-mode .login-container {
            background: var(--card-dark);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .login-left {
            flex: 1;
            background: var(--gradient-primary);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: cover;
        }

        .login-right {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--white);
            transition: background 0.5s ease;
        }

        body.dark-mode .login-right {
            background: var(--card-dark);
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            animation: fadeInDown 0.8s ease-out;
        }

        .logo-icon {
            font-size: 32px;
            margin-right: 12px;
            color: var(--primary);
            animation: waterDrop 2s infinite alternate;
        }

        body.dark-mode .logo-icon {
            color: #4dabf7;
        }

        .logo-text {
            font-weight: 800;
            font-size: 24px;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #2c3e50;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        body.dark-mode .welcome-title {
            color: var(--text-dark);
        }

        .welcome-subtitle {
            font-size: 16px;
            color: var(--secondary);
            margin-bottom: 40px;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        body.dark-mode .welcome-subtitle {
            color: var(--text-muted-dark);
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        body.dark-mode .form-label {
            color: var(--text-dark);
        }

        .form-control {
            width: 100%;
            padding: 16px 18px;
            border-radius: 12px;
            border: 2px solid rgba(0, 0, 0, 0.08);
            font-size: 15px;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.8);
        }

        body.dark-mode .form-control {
            background: rgba(30, 30, 46, 0.8);
            border: 2px solid var(--border-dark);
            color: var(--text-dark);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 8px 25px rgba(0, 123, 255, 0.15);
            transform: translateY(-2px);
        }

        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary);
            font-size: 18px;
            transition: color 0.3s ease;
        }

        body.dark-mode .input-icon {
            color: var(--text-muted-dark);
        }

        .input-with-icon .form-control {
            padding-left: 50px;
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--secondary);
            font-size: 18px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 14px;
            animation: fadeInUp 0.8s ease-out 0.8s both;
        }

        .form-check {
            display: flex;
            align-items: center;
        }

        .form-check-input {
            margin-right: 8px;
            transform: scale(1.1);
        }

        .forgot-password {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .forgot-password:hover {
            text-decoration: underline;
            transform: translateX(2px);
        }

        .btn {
            padding: 16px 24px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            width: 100%;
            font-size: 16px;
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
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3);
            animation: fadeInUp 0.8s ease-out 1s both;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 123, 255, 0.4);
        }

        .login-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: var(--secondary);
            animation: fadeInUp 0.8s ease-out 1.4s both;
        }

        body.dark-mode .login-footer {
            color: var(--text-muted-dark);
        }

        .login-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .feature-list {
            list-style: none;
            margin-top: 40px;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-size: 16px;
            position: relative;
            z-index: 1;
            opacity: 0;
            animation: slideInLeft 0.8s ease-out forwards;
        }

        .feature-list li:nth-child(1) { animation-delay: 0.2s; }
        .feature-list li:nth-child(2) { animation-delay: 0.4s; }
        .feature-list li:nth-child(3) { animation-delay: 0.6s; }
        .feature-list li:nth-child(4) { animation-delay: 0.8s; }

        .feature-list i {
            background: rgba(255, 255, 255, 0.2);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 18px;
            transition: transform 0.3s ease;
        }

        .feature-list li:hover i {
            transform: scale(1.1) rotate(5deg);
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            overflow: hidden;
            z-index: 0;
        }

        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            opacity: 0;
            animation: shapeAppear 1s ease-out forwards, float 8s ease-in-out infinite;
        }

        .shape-1 {
            width: 80px;
            height: 80px;
            top: 10%;
            right: 10%;
            animation-delay: 0.5s, 1s;
        }

        .shape-2 {
            width: 120px;
            height: 120px;
            bottom: 15%;
            left: 5%;
            animation-delay: 0.7s, 1.2s;
        }

        .shape-3 {
            width: 60px;
            height: 60px;
            bottom: 25%;
            right: 20%;
            animation-delay: 0.9s, 1.4s;
        }

        .theme-toggle {
            position: absolute;
            top: 30px;
            right: 30px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #0071E9;
            font-size: 20px;
            z-index: 10;
            transition: var(--transition);
            animation: fadeIn 1s ease-out 1s both;
        }

        .theme-toggle:hover {
            transform: rotate(30deg) scale(1.1);
            background: rgba(255, 255, 255, 0.3);
        }

        body.dark-mode .theme-toggle {
            background: rgba(0, 0, 0, 0.2);
            color: #0071E9;
        }

        /* Animations */
        @keyframes containerSlideIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes waterDrop {
            0% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(-5px) scale(1.05);
            }
            100% {
                transform: translateY(0) scale(1);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(10deg);
            }
        }

        @keyframes shapeAppear {
            from {
                opacity: 0;
                transform: scale(0);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @keyframes progressFill {
            0% { width: 30%; }
            100% { width: 80%; }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                max-width: 450px;
            }

            .login-left, .login-right {
                padding: 40px 30px;
            }

            .login-left {
                order: 2;
            }

            .login-right {
                order: 1;
            }

            .welcome-title {
                font-size: 24px;
            }

            .feature-list {
                margin-top: 30px;
            }

            .feature-list li {
                font-size: 14px;
            }

            .theme-toggle {
                top: 20px;
                right: 20px;
                width: 40px;
                height: 40px;
                font-size: 18px;
            }

            .background-elements {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .login-left, .login-right {
                padding: 30px 20px;
            }

            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .logo-text {
                font-size: 20px;
            }

            .welcome-title {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <!-- Background Elements -->
    <div class="background-elements">
        <div class="chart-silhouette chart-1"></div>
        <div class="chart-silhouette chart-2"></div>
        <div class="progress-silhouette progress-1">
            <div class="progress-bar-fill"></div>
        </div>
        <div class="progress-silhouette progress-2">
            <div class="progress-bar-fill"></div>
        </div>
        <div class="graph-silhouette graph-1"></div>
    </div>

    <button class="theme-toggle" id="themeToggle">
        <i class="bi bi-moon"></i>
    </button>

    <div class="login-container">
        <div class="login-left">
            <div class="floating-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>
            <h1 style="font-size: 32px; margin-bottom: 20px; position: relative; z-index: 1; animation: fadeInDown 0.8s ease-out 0.2s both;">Selamat Datang di Pasmalut ERP</h1>
            <p style="font-size: 18px; margin-bottom: 30px; opacity: 0.9; position: relative; z-index: 1; animation: fadeInUp 0.8s ease-out 0.4s both;">
                Versi.1.0.0
            </p>
            <ul class="feature-list">
                <li>
                    <i class="bi bi-graph-up"></i>
                    <span>Analitik penjualan real-time</span>
                </li>
                <li>
                    <i class="bi bi-people"></i>
                    <span>Manajemen pelanggan terpusat</span>
                </li>
                <li>
                    <i class="bi bi-file-text"></i>
                    <span>Laporan keuangan otomatis</span>
                </li>
                <li>
                    <i class="bi bi-shield-check"></i>
                    <span>Keamanan data terjamin</span>
                </li>
            </ul>
        </div>

        <div class="login-right">
            <div class="logo">
                 <object data="{{ asset('assets/logo.svg') }}" width="75" height="75"> </object>
                <div class="logo-text">Pasmalut</div>
            </div>

            <h2 class="welcome-title">Masuk ke Akun Anda</h2>
			 <x-auth-session-status class="mb-4" :status="session('status')" />
            <p class="welcome-subtitle">Silakan masuk untuk mengakses dashboard Pasmalut</p>

            <form id="loginForm" method="POST" action="{{ route('login') }}">
			@csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-with-icon">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" class="form-control" id="email" name="email" :value="old('email')" placeholder="nama@perusahaan.com" required>
                    </div>
					 <div class="error-message">

                             <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <div class="input-with-icon">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
					 <div class="error-message">

                             <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>
                </div>

                <div class="form-options">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Ingat saya</label>
                    </div>
                    <a href="#" class="forgot-password">Lupa kata sandi?</a>
                </div>

                <button type="submit" class="btn btn-primary">Masuk</button>
            </form>
        </div>
    </div>

    <script>
        // Theme Toggle Functionality
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = themeToggle.querySelector('i');

        // Check for saved theme preference or respect OS preference
        const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
        const currentTheme = localStorage.getItem('theme');

        if (currentTheme === 'dark' || (!currentTheme && prefersDarkScheme.matches)) {
            document.body.classList.add('dark-mode');
            themeIcon.classList.remove('bi-moon');
            themeIcon.classList.add('bi-sun');
        }

        themeToggle.addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');

            if (document.body.classList.contains('dark-mode')) {
                themeIcon.classList.remove('bi-moon');
                themeIcon.classList.add('bi-sun');
                localStorage.setItem('theme', 'dark');
            } else {
                themeIcon.classList.remove('bi-sun');
                themeIcon.classList.add('bi-moon');
                localStorage.setItem('theme', 'light');
            }

            // Add click animation
            this.style.animation = 'pulse 0.5s ease';
            setTimeout(() => {
                this.style.animation = '';
            }, 500);
        });

        // Password Toggle Functionality
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');
        const passwordIcon = passwordToggle.querySelector('i');

        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Toggle icon
            if (type === 'text') {
                passwordIcon.classList.remove('bi-eye');
                passwordIcon.classList.add('bi-eye-slash');
            } else {
                passwordIcon.classList.remove('bi-eye-slash');
                passwordIcon.classList.add('bi-eye');
            }

            // Add animation
            this.style.transform = 'translateY(-50%) scale(1.2)';
            setTimeout(() => {
                this.style.transform = 'translateY(-50%) scale(1)';
            }, 200);
        });
        // Animasi untuk form elements
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
                this.parentElement.querySelector('.input-icon').style.color = 'var(--primary)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
                this.parentElement.querySelector('.input-icon').style.color = '';
            });
        });

        // Add water ripple effect to buttons
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;

                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');

                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add CSS for ripple effect
        const style = document.createElement('style');
        style.textContent = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.6);
                transform: scale(0);
                animation: ripple-animation 0.6s linear;
            }

            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }

            .spinner {
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
