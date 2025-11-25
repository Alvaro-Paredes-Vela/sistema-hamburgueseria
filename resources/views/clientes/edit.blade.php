<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente - DrinkFood (Firestore)</title>
    <!-- Incluimos Bootstrap para mantener el estilo base solicitado -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <!-- Incluimos Tailwind CSS para estilos modernos y responsivos (requerido por las instrucciones) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Estilos personalizados para el formulario */
        .container-custom {
            max-width: 800px;
        }
        .btn-primary-custom {
            background-color: #dc3545; /* Color rojo de Bootstrap Danger */
            border-color: #dc3545;
            transition: background-color 0.2s, border-color 0.2s;
        }
        .btn-primary-custom:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen p-4">

    <!-- Contenedor del Formulario de Edición -->
    <div class="container container-custom mx-auto mt-8 p-6 bg-white shadow-xl rounded-lg border border-gray-200">
        <h1 class="text-3xl font-bold mb-6 text-center text-red-600">
            <i class="bi bi-pencil-square me-2"></i> Editar Cliente
        </h1>

        <!-- Mensajes de Alerta/Error (Simulación de Laravel errors/session success) -->
        <div id="message-container" class="mb-4"></div>

        <!-- Formulario de Edición -->
        <form id="edit-client-form" onsubmit="handleUpdate(event)">
            <!-- Simulación de @csrf y @method('PUT') -->

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <!-- Nombre -->
                <div class="mb-4">
                    <label for="nombre" class="form-label block text-gray-700 font-semibold mb-1">
                        <i class="bi bi-person-fill me-1"></i> Nombre:
                    </label>
                    <input type="text" name="nombre" id="nombre" class="form-control" required 
                           placeholder="Nombre completo del cliente"
                           minlength="3" maxlength="100">
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="form-label block text-gray-700 font-semibold mb-1">
                        <i class="bi bi-envelope-fill me-1"></i> Email:
                    </label>
                    <input type="email" name="email" id="email" class="form-control" required 
                           placeholder="ejemplo@correo.com">
                </div>

                <!-- Teléfono -->
                <div class="mb-4">
                    <label for="telefono" class="form-label block text-gray-700 font-semibold mb-1">
                        <i class="bi bi-telephone-fill me-1"></i> Teléfono:
                    </label>
                    <input type="text" name="telefono" id="telefono" class="form-control" 
                           placeholder="9 digitos, ej: 987654321">
                </div>
                
                <!-- Pedidos Totales (Para la lógica de fidelidad) -->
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
                    <!-- Usamos input type="date" para mejor experiencia móvil -->
                    <input type="date" name="last_order_date" id="last_order_date" class="form-control">
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="d-flex justify-content-end mt-4 gap-3">
                <button type="button" class="btn btn-secondary shadow-md" onclick="alertMessage('Función Cancelar: En una aplicación real, volvería a la lista.', 'info')">
                    <i class="bi bi-x-circle me-1"></i> Cancelar
                </button>
                <button type="submit" id="submit-btn" class="btn btn-primary-custom text-white shadow-md">
                    <i class="bi bi-save me-1"></i> Actualizar Cliente
                </button>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS (necesario para componentes como alertas, aunque usamos un mensaje personalizado) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- FIREBASE SETUP & LOGIC -->
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged, setPersistence, browserLocalPersistence } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, doc, setDoc, getDoc, updateDoc, setLogLevel } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

        // Global Variables provided by the environment
        const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
        const firebaseConfig = typeof __firebase_config !== 'undefined' ? JSON.parse(__firebase_config) : { apiKey: "mock-api-key", projectId: "mock-project-id" };
        const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : null;

        let db;
        let auth;
        let userId = null;
        let isAuthReady = false;

        // Hardcoded client ID for demonstration (Simulates reading ID from URL/Route)
        // This client MUST be created in Firestore first to be fetched/edited.
        const CLIENT_ID_TO_EDIT = 'cliente_ejemplo_001'; 
        
        // --- Utility Functions ---

        /**
         * Converts date string (YYYY-MM-DD) to a Firestore Timestamp or null.
         * For simplicity in this demo, we'll keep it as a string.
         */
        function formatDate(dateString) {
            if (!dateString) return '';
            // If the date is already in 'YYYY-MM-DD' format, return it.
            return dateString;
        }

        /**
         * Displays dynamic messages (success/error/info) in the UI.
         */
        function alertMessage(msg, type = 'success') {
            const container = document.getElementById('message-container');
            const alertClass = type === 'success' ? 'alert-success' : 
                               type === 'error' ? 'alert-danger' : 'alert-info';
            const iconClass = type === 'success' ? 'bi-check-circle-fill' : 
                              type === 'error' ? 'bi-exclamation-triangle-fill' : 'bi-info-circle-fill';

            const html = `
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    <i class="bi ${iconClass} me-1"></i> ${msg}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            container.innerHTML = html;
            
            // Auto-hide success/info messages after a few seconds
            if (type !== 'error') {
                 setTimeout(() => {
                    const alert = container.querySelector('.alert');
                    if (alert) alert.classList.add('hidden');
                 }, 5000);
            }
        }
        
        // --- Firestore Setup and Data Management ---

        /**
         * Initializes Firebase and authenticates the user.
         */
        async function initializeFirebase() {
            try {
                const app = initializeApp(firebaseConfig);
                db = getFirestore(app);
                auth = getAuth(app);
                
                // Set Firestore log level for debugging
                setLogLevel('debug');

                // Use session or local persistence if available, though custom token often overrides
                await setPersistence(auth, browserLocalPersistence);

                // Wait for auth state to be ready
                if (initialAuthToken) {
                    await signInWithCustomToken(auth, initialAuthToken);
                } else {
                    await signInAnonymously(auth);
                }

                return new Promise(resolve => {
                    onAuthStateChanged(auth, (user) => {
                        if (user) {
                            userId = user.uid;
                            isAuthReady = true;
                            console.log("Firebase initialized and user signed in:", userId);
                            resolve();
                        } else {
                            // Should not happen if signInAnonymously succeeds
                            alertMessage("Error: Falló la autenticación inicial.", 'error');
                            console.error("Authentication failed.");
                            resolve(); 
                        }
                    });
                });
            } catch (error) {
                console.error("Error initializing Firebase:", error);
                alertMessage(`Error de inicialización: ${error.message}`, 'error');
            }
        }

        /**
         * Gets the Firestore document reference for the specific client.
         */
        function getClientDocRef(clientId) {
            if (!userId) {
                console.error("User ID is not set. Cannot get document reference.");
                return null;
            }
            // Private data path: /artifacts/{appId}/users/{userId}/clientes/{clientId}
            const docPath = `/artifacts/${appId}/users/${userId}/clientes/${clientId}`;
            return doc(db, docPath);
        }

        /**
         * Loads client data and populates the form.
         */
        async function loadClientData() {
            if (!isAuthReady || !db) return;

            const docRef = getClientDocRef(CLIENT_ID_TO_EDIT);
            if (!docRef) return;

            try {
                const docSnap = await getDoc(docRef);

                if (docSnap.exists()) {
                    const clientData = docSnap.data();
                    console.log("Client data loaded:", clientData);

                    // Populate form fields with existing data
                    document.getElementById('nombre').value = clientData.nombre || '';
                    document.getElementById('email').value = clientData.email || '';
                    document.getElementById('telefono').value = clientData.telefono || '';
                    document.getElementById('pedidos_totales').value = clientData.pedidos_totales || 0;
                    
                    // Format and populate date field
                    document.getElementById('last_order_date').value = formatDate(clientData.last_order_date);

                } else {
                    // Client does not exist, creating a default one for editing demo
                    await createDefaultClient(docRef);
                }

            } catch (error) {
                console.error("Error loading client data:", error);
                alertMessage(`Error al cargar datos del cliente: ${error.message}`, 'error');
            }
        }

        /**
         * Creates a default client if the specified ID is not found.
         * This ensures the demo is functional immediately.
         */
        async function createDefaultClient(docRef) {
             const defaultData = {
                id: CLIENT_ID_TO_EDIT,
                nombre: "Cliente Demo Edit",
                email: "demo.edit@food.com",
                telefono: "555-1234",
                pedidos_totales: 7,
                last_order_date: '2025-10-20',
                createdAt: new Date().toISOString()
            };
            await setDoc(docRef, defaultData);
            console.log("Created default client for editing.");
            alertMessage("Cliente de demostración creado. Puedes editar los campos ahora.", 'info');
            
            // Reload the data to populate the form
            loadClientData();
        }


        // --- Update Handler ---

        window.handleUpdate = async function (event) {
            event.preventDefault();
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Actualizando...';
            
            if (!isAuthReady || !db) {
                alertMessage("Base de datos no lista. Por favor, espere.", 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Actualizar Cliente';
                return;
            }

            const form = event.target;
            const updatedData = {
                nombre: form.nombre.value,
                email: form.email.value,
                telefono: form.telefono.value,
                pedidos_totales: parseInt(form.pedidos_totales.value, 10),
                last_order_date: form.last_order_date.value, // Keep as string for simple date input
                updatedAt: new Date().toISOString()
            };

            const docRef = getClientDocRef(CLIENT_ID_TO_EDIT);

            try {
                // Use updateDoc to apply partial changes
                await updateDoc(docRef, updatedData);

                alertMessage(`Cliente ${updatedData.nombre} actualizado exitosamente.`, 'success');
                console.log("Client updated successfully:", updatedData);
                
                // Simulate redirect to index page after success
                // In a real app: window.location.href = '/clientes/index';

            } catch (error) {
                console.error("Error updating client:", error);
                alertMessage(`Error al actualizar: ${error.message}`, 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-save me-1"></i> Actualizar Cliente';
            }
        };

        // --- Initialization ---

        window.addEventListener('load', async () => {
            await initializeFirebase();
            // Once authenticated, load the data
            loadClientData();
        });

    </script>
</body>
</html>