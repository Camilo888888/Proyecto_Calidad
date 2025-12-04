<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - CelularShop</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" 
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            color: white;
        }

        .login-box {
            background: rgba(0, 0, 0, 0.30);
            width: 420px;
            padding: 35px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 20px rgba(0,0,0,0.25);
            animation: fadeIn 1.1s ease-in-out;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
        }

        label {
            font-weight: bold;
            color: #f1f1f1;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background-color: #f8f9fc;
            color: #4e73df;
            font-weight: bold;
            border-radius: 50px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: white;
            transform: scale(1.05);
        }

        a {
            color: #d1e7ff;
        }

        a:hover {
            color: white;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h2>Iniciar Sesión</h2>

        <!-- Mensaje de estado -->
        @if (session('status'))
            <div class="alert alert-info text-dark">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label for="email">Correo electrónico</label>
                <input type="email" 
                       class="form-control" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus>
                @error('email')
                    <small class="text-warning">{{ $message }}</small>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password">Contraseña</label>
                <input type="password" 
                       class="form-control" 
                       id="password"
                       name="password"
                       required>
                @error('password')
                    <small class="text-warning">{{ $message }}</small>
                @enderror
            </div>

            <!-- Remember me -->
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Recordarme</label>
            </div>

            <!-- Botón -->
            <button class="btn btn-login" type="submit">
                Entrar
            </button>

            <div class="text-center mt-3">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>
        </form>
    </div>

</body>
</html>
