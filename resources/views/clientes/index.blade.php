<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Clientes - DrinkFood</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/resources/css/app.css">
</head>
<body>
<div class="container mt-5">
    
    <h1 class="mb-4 text-center text-danger">🍔 Gestión de Clientes</h1>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('clientes.create') }}" class="btn btn-crear">
            <i class="bi bi-plus-circle-fill me-2"></i> Nuevo Cliente
        </a>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-0" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-striped table-custom align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th><i class="bi bi-person-fill"></i> Nombre</th>
                    <th><i class="bi bi-envelope-fill"></i> Email</th>
                    <th><i class="bi bi-telephone-fill"></i> Teléfono</th>
                    <th><i class="bi bi-award-fill"></i> Fidelidad</th>
                    <th><i class="bi bi-clock-history"></i> Último Pedido</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->id }}</td>
                        <td>{{ $cliente->nombre }}</td>
                        <td>{{ $cliente->email }}</td>
                        <td>{{ $cliente->telefono }}</td>
                        
                        {{-- Nuevo campo: Etiqueta de Fidelidad (Ejemplo de Blade) --}}
                        <td>
                            @if($cliente->pedidos_totales > 10)
                                <span class="badge bg-danger">VIP Master</span>
                            @elseif($cliente->pedidos_totales > 3)
                                <span class="badge bg-warning text-dark">Frecuente</span>
                            @else
                                <span class="badge bg-secondary">Nuevo</span>
                            @endif
                        </td>
                        
                        {{-- Nuevo campo: Último Pedido (Asumiendo un campo last_order_date) --}}
                        <td>{{ $cliente->last_order_date ?? 'N/A' }}</td>

                        <td>
                            <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-outline-primary me-2" title="Editar">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar" onclick="return confirm('¿Confirma que desea eliminar a {{ $cliente->nombre }}?')">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> No hay clientes registrados en la base de datos.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>