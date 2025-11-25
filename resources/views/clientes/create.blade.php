<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cliente - DrinkFood (Firestore)</title>
    <!-- Incluimos Bootstrap para mantener el estilo base solicitado -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <!-- Incluimos Tailwind CSS para estilos modernos y responsivos -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Estilos personalizados para el formulario */
        .container-custom {
            max-width: 800px;
        }
        .btn-success-custom {
            background-color: #28a745; /* Color verde de Bootstrap Success */
            border-color: #28a745;
            transition: background-color 0.2s, border-color 0.2s;
        }
        .btn-success-custom:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25);
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen p-4">

    <!-- Contenedor del Formulario de Creación -->
    <div class="container container-custom mx-auto mt-8 p-6 bg-white shadow-xl rounded-lg border border-gray-200">
        <h1 class="text-3xl font-bold mb-6 text-center text-green-600">
            <i class="bi bi-person-plus-fill me-2"></i> Crear Nuevo Cliente
        </h1>
        
        <!-- Botón para volver a la lista (simulación) -->
        <div class="mb-4">
            <button type="button" class="btn btn-secondary shadow-sm" onclick="alertMessage('Función Volver: En una aplicación real, volvería a la lista de clientes.', 'info')">
                <i class="bi bi-arrow-left-circle me-1"></i> Volver
            </button>
        </div>

        <!-- Mensajes de Alerta/Error (Simulación de Laravel errors/session success) -->
        <div id="message-container" class="mb-4"></div>

        <!-- Formulario de Creación -->
        <form id="create-client-form" onsubmit="handleStore(event)">
            <!-- Simulación de @csrf -->

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <!-- Nombre (Required) -->
                <div class="mb-4">
                    <label for="nombre" class="form-label block text-gray-700 font-semibold mb-1">
                        <i class="bi bi-person-fill me-1"></i> Nombre:
                    </label>
                    <input type="text" name="nombre" id="nombre" class="form-control" required 
                           placeholder="Nombre completo del cliente"
                           minlength="3" maxlength="100" value="">
                </div>

                <!-- Email (Required) -->
                <div class="mb-4">
                    <label for="email" class="form-label block text-gray-700 font-semibold mb-1">
                        <i class="bi bi-envelope-fill me-1"></i> Email:
                    </label>
                    <input type="email" name="email" id="email" class="form-control" required 
                           placeholder="ejemplo@correo.com" value="">
                </div>

                <!-- Teléfono -->
                <div class="mb-4">
                    <label for="telefono" class="form-label block text-gray-700 font-semibold mb-1">
                        <i class="bi bi-telephone-fill me-1"></i> Teléfono:
                    </label>
                    <input type="text" name="telefono" id="telefono" class="form-control" 
                           placeholder="9 digitos, ej: 987654321" value="">
                </div>
                
                <!-- Pedidos Totales (Default 0) -->
                <div class="mb-4">
                    <label for="pedidos_totales" class="form-label block text-gray-700 font-semibold mb-1">
                        <i class="bi bi-award-fill me-1"></i> Pedidos Totales:
                    </label>
                    <input type="number" name="pedidos_totales" id="pedidos_totales" class="form-control" 
                           min="0" max="999" value="0" required>
                </div>

                <!-- Último Pedido -->
                <div class="mb-4 md:col-span-2">
                    <label for="last_order_date" class="form-label block text-gray-700 font-semibold mb-1">
                        <i class="bi bi-clock-history me-1"></i> Fecha Último Pedido:
                    </label>
                    <!-- Default to today's date -->
                    <input type="date" name="last_order_date" id="last_order_date" class="form-control" value="">
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="d-flex justify-content-end mt-4 gap-3">
                <button type="submit" id="submit-btn" class="btn btn-success-custom text-white shadow-md">
                    <i class="bi bi-check-circle-fill me-1"></i> Guardar Cliente
                </button>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS (necesario para componentes como alertas) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- FIREBASE SETUP & LOGIC -->
   
</body>
</html>