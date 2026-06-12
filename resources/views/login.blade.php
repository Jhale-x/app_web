<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
            overflow: hidden;
        }

        .background {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
        }

        .circle:nth-child(1) {
            width: 250px;
            height: 250px;
            background: #3b82f6;
            top: 10%;
            left: 10%;
        }

        .circle:nth-child(2) {
            width: 300px;
            height: 300px;
            background: #06b6d4;
            bottom: 5%;
            right: 8%;
        }

        .login-card {
            position: relative;
            width: 420px;
            padding: 40px;
            border-radius: 25px;
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, .15);
            box-shadow: 0 20px 40px rgba(0, 0, 0, .35);
            color: white;
            z-index: 10;
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo .icon {
            width: 75px;
            height: 75px;
            margin: auto;
            border-radius: 50%;
            background: rgba(255, 255, 255, .15);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
        }

        h2 {
            text-align: center;
            font-size: 28px;
            margin-top: 15px;
        }

        .subtitle {
            text-align: center;
            color: #cbd5e1;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 18px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .input-group input {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, .12);
            color: white;
            outline: none;
        }

        .input-group input::placeholder {
            color: #cbd5e1;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #3b82f6;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            background: #2563eb;
        }

        .error {
            margin-bottom: 15px;
            background: rgba(239, 68, 68, .2);
            border: 1px solid rgba(239, 68, 68, .4);
            padding: 12px;
            border-radius: 10px;
            color: #fecaca;
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="background">
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <div class="login-card">

        <div class="logo">
            <div class="icon">🏪</div>
            <h2>Bienvenido</h2>
            <p class="subtitle">Sistema de Gestión Comercial</p>
        </div>

        @if (session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="input-group">
                <label>Correo electrónico</label>
                <input type="email" name="email" placeholder="Ingrese su correo" required>
            </div>

            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Ingrese su contraseña" required>
            </div>

            <button type="submit" class="btn-login">
                Ingresar al Sistema
            </button>
        </form>

        <div class="footer">
            © 2026 Sistema de Gestión Comercial
        </div>

    </div>

</body>

</html>
