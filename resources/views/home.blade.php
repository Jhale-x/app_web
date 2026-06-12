<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal</title>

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
            background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
            color: white;
            padding: 30px;
        }

        .background {
            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
        }

        .circle:nth-child(1) {
            width: 300px;
            height: 300px;
            background: #3b82f6;
            top: -50px;
            left: -50px;
        }

        .circle:nth-child(2) {
            width: 350px;
            height: 350px;
            background: #06b6d4;
            bottom: -100px;
            right: -50px;
        }

        .header {
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 25px;
            padding: 25px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 30px;
        }

        .header p {
            color: #cbd5e1;
        }

        .logout {
            text-decoration: none;
            background: #ef4444;
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            transition: .3s;
        }

        .logout:hover {
            background: #dc2626;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .card {
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 25px;
            padding: 25px;
            text-decoration: none;
            color: white;
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, .12);
        }

        .icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            color: #cbd5e1;
            font-size: 14px;
        }

        .content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        .panel {
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 25px;
            padding: 25px;
        }

        .panel h2 {
            margin-bottom: 20px;
        }

        .actividad {
            background: rgba(255, 255, 255, .05);
            border-left: 4px solid #3b82f6;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .actividad strong {
            display: block;
            margin-bottom: 5px;
        }

        .stats {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .stat {
            background: rgba(255, 255, 255, .05);
            padding: 18px;
            border-radius: 15px;
        }

        .stat h3 {
            font-size: 30px;
            margin-bottom: 5px;
        }

        .stat p {
            color: #cbd5e1;
        }

        @media(max-width:900px) {

            .content {
                grid-template-columns: 1fr;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <div class="background">
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <div class="header">

        <div>
            <h1>👋 Bienvenido, {{ session('user_name') }}</h1>
            <p>Panel principal del sistema de gestión comercial</p>
        </div>

        <a href="{{ route('logout') }}" class="logout">
            Cerrar Sesión
        </a>

    </div>

    <div class="cards">

        <a href="{{ route('productos.index') }}" class="card">
            <div class="icon">📦</div>
            <h3>Productos</h3>
            <p>Administrar inventario, stock y precios.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">🛒</div>
            <h3>Ventas</h3>
            <p>Registrar y consultar ventas realizadas.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">👥</div>
            <h3>Usuarios</h3>
            <p>Gestionar accesos al sistema.</p>
        </a>

        <a href="#" class="card">
            <div class="icon">📊</div>
            <h3>Reportes</h3>
            <p>Visualizar estadísticas y resultados.</p>
        </a>

    </div>

    <div class="content">

        <div class="panel">

            <h2>Actividad reciente</h2>

            <div class="actividad">
                <strong>📦 Producto registrado</strong>
                Nuevo producto agregado al inventario.
            </div>

            <div class="actividad">
                <strong>🛒 Venta realizada</strong>
                Se registró una nueva venta correctamente.
            </div>

            <div class="actividad">
                <strong>📈 Actualización</strong>
                Información del sistema sincronizada.
            </div>

        </div>

        <div class="panel">

            <h2>Resumen General</h2>

            <div class="stats">

                <div class="stat">
                    <h3>{{ $totalProductos ?? 0 }}</h3>
                    <p>Productos</p>
                </div>

                <div class="stat">
                    <h3>0</h3>
                    <p>Ventas Hoy</p>
                </div>

                <div class="stat">
                    <h3>S/ 0.00</h3>
                    <p>Ingresos</p>
                </div>

            </div>

        </div>

    </div>

</body>

</html>
