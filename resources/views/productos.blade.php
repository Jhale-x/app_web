<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
            top: -80px;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .title h1 {
            font-size: 32px;
        }

        .title p {
            color: #cbd5e1;
        }

        .btn-add {
            border: none;
            background: #3b82f6;
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
        }

        .glass {
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 25px;
            padding: 25px;
        }

        table {
            width: 100%;
            color: white;
        }

        thead {
            border-bottom: 1px solid rgba(255, 255, 255, .15);
        }

        th,
        td {
            padding: 15px;
        }

        tr {
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .btn-edit {
            background: #f59e0b;
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 10px;
        }

        .btn-delete {
            background: #ef4444;
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 10px;
        }

        .btn-home {
            text-decoration: none;
            color: white;
            background: rgba(255, 255, 255, .1);
            padding: 12px 18px;
            border-radius: 12px;
        }

        .modal-content {
            border-radius: 20px;
        }

        .form-control {
            margin-bottom: 10px;
        }
    </style>

</head>

<body>

    <div class="background">
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <div class="header">

        <div class="title">
            <h1>📦 Gestión de Productos</h1>
            <p>Administra el inventario del sistema</p>
        </div>

        <div>
            <a href="{{ route('home') }}" class="btn-home">
                ← Inicio
            </a>

            <button class="btn-add" data-bs-toggle="modal" data-bs-target="#crearModal">
                + Nuevo Producto
            </button>
        </div>

    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="glass">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($productos as $producto)
                    <tr>

                        <td>{{ $producto->id }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->descripcion }}</td>
                        <td>S/ {{ $producto->precio }}</td>
                        <td>{{ $producto->stock }}</td>

                        <td>

                            <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#editar{{ $producto->id }}">
                                Editar
                            </button>

                            <button class="btn-delete" data-bs-toggle="modal"
                                data-bs-target="#eliminar{{ $producto->id }}">
                                Eliminar
                            </button>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            No existen productos registrados
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>
    @foreach ($productos as $producto)
        <!-- MODAL EDITAR -->

        <div class="modal fade" id="editar{{ $producto->id }}" tabindex="-1">

            ```
            <div class="modal-dialog">

                <div class="modal-content">

                    <form action="{{ route('productos.update', $producto->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title">Editar Producto</h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>
                        </div>

                        <div class="modal-body">

                            <input type="text" name="nombre" value="{{ $producto->nombre }}" class="form-control"
                                required>

                            <input type="text" name="descripcion" value="{{ $producto->descripcion }}"
                                class="form-control">

                            <input type="number" step="0.01" name="precio" value="{{ $producto->precio }}"
                                class="form-control" required>

                            <input type="number" name="stock" value="{{ $producto->stock }}" class="form-control"
                                required>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Cancelar
                            </button>

                            <button type="submit" class="btn btn-primary">
                                Actualizar
                            </button>

                        </div>

                    </form>

                </div>

            </div>
            ```

        </div>

        <!-- MODAL ELIMINAR -->

        <div class="modal fade" id="eliminar{{ $producto->id }}" tabindex="-1">

            ```
            <div class="modal-dialog">

                <div class="modal-content">

                    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <div class="modal-header">

                            <h5 class="modal-title">
                                Confirmar Eliminación
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>

                        </div>

                        <div class="modal-body text-center">

                            ¿Desea eliminar el producto?

                            <br><br>

                            <strong>
                                {{ $producto->nombre }}
                            </strong>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Cancelar
                            </button>

                            <button type="submit" class="btn btn-danger">
                                Eliminar
                            </button>

                        </div>

                    </form>

                </div>

            </div>
            ```

        </div>
    @endforeach


    {{-- Modal Crear --}}

    <div class="modal fade" id="crearModal">

        <div class="modal-dialog">

            <div class="modal-content">

                <form action="{{ route('productos.store') }}" method="POST">

                    @csrf

                    <div class="modal-header">
                        <h5>Nuevo Producto</h5>
                    </div>

                    <div class="modal-body">

                        <input type="text" name="nombre" placeholder="Nombre" class="form-control" required>

                        <input type="text" name="descripcion" placeholder="Descripción" class="form-control">

                        <input type="number" step="0.01" name="precio" placeholder="Precio"
                            class="form-control" required>

                        <input type="number" name="stock" placeholder="Stock" class="form-control" required>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success">
                            Guardar
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
