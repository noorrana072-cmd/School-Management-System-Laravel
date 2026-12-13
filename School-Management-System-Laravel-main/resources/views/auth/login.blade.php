<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Login</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #d1d5db; /* Fallback color */
            background-image: url("{{ asset('images/login-bg.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .login-container {
            display: flex;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            min-height: 500px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .login-left {
            flex: 1;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            flex-direction: column;
        }

        .login-right {
            flex: 1;
            background-color: #eef2f6; /* Light blueish background */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .illustration {
            max-width: 100%;
            height: auto;
        }

        .login-form-wrapper {
            width: 100%;
            max-width: 340px;
        }

        .login-title {
            color: #1e3a8a; /* Dark blue title */
            font-weight: 600;
            font-size: 1.75rem;
            margin-bottom: 8px;
            text-align: center;
        }

        .login-subtitle {
            color: #64748b;
            font-size: 0.85rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-control {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 0.9rem;
            color: #334155;
            box-shadow: none;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 500;
            color: #475569;
            margin-bottom: 6px;
            display: block;
        }

        .password-wrapper {
            position: relative;
        }

        .view-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #3b82f6; /* Blue color */
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
        }

        .view-password:hover {
            color: #1e3a8a; /* Darker blue on hover */
        }

        .btn-login {
            background-color: #1d4ed8;
            border: none;
            color: white;
            font-weight: 500;
            border-radius: 6px;
            padding: 10px;
            width: 100%;
            margin-top: 15px;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background-color: #1e3a8a;
            color: white;
        }

        .create-account {
            text-align: center;
            margin-top: 20px;
            font-size: 0.8rem;
            color: #64748b;
        }

        .create-account a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .create-account a:hover {
            text-decoration: underline;
        }

        .alert-custom {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 6px;
            padding: 10px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            .login-left {
                display: none; /* Hide illustration on small screens */
            }
            .login-right {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Left Side: Illustration -->
        <div class="login-left">
            <img src="{{ asset('images/education.png') }}" alt="Education Illustration" class="illustration" style="width: 320px; margin-bottom: 20px; border-radius: 12px;">
            <h3 style="color: #3b82f6; font-weight: 700; letter-spacing: 1px; font-size: 1.5rem; text-transform: uppercase;">Education</h3>
        </div>

        <!-- Right Side: Login Form -->
        <div class="login-right">
            <div class="login-form-wrapper">
                <h1 class="login-title">System Login</h1>
                <p class="login-subtitle fst-italic fw-bold text-dark">"Education is the most powerful weapon you can use to change the world."</p>

                @if(session('error'))
                    <div class="alert-custom">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Email or Roll No</label>
                        <input type="text" name="login_id" class="form-control" placeholder="example@email.com" value="{{ old('login_id') }}" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                            <button type="button" class="view-password" onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login">Login</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>
