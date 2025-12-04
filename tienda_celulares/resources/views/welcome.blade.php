<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Celulares</title>

    <!-- Bootstrap CDN para estilos rápidos -->
    <link rel="stylesheet" 
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-family: 'Segoe UI', sans-serif;
        }

        .welcome-box {
            background: rgba(0, 0, 0, 0.3);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            width: 450px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
            animation: fadeIn 1.2s ease-in-out;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            font-weight: bold;
        }

        p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .btn-entrar {
            margin-top: 20px;
            background-color: #f8f9fc;
            color: #4e73df;
            font-weight: bold;
            padding: 12px 25px;
            border-radius: 50px;
            transition: 0.3s;
        }

        .btn-entrar:hover {
            background-color: white;
            transform: scale(1.05);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>
    <div class="welcome-box">
        <h1>Bienvenido</h1>
        <p>A <strong>Tienda CelularShop</strong></p>

        <a href="{{ route('login') }}" class="btn btn-entrar">
            Entrar
        </a>
    </div>
</body>
</html>
