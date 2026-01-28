<?php
session_start();
echo "<h1>Bienvenido</h1>"
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Nacional de Centros de Acopio</title>
    <style>
        :root {
            --primary-color: #13322B;
            --secondary-color: #9D2449;
            --accent-color: #BC955C;
            --text-color: #1B1B1B;
            --light-gray: #f5f5f5;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        body {
            line-height: 1.6;
            color: var(--text-color);
        }
		
		<!--body {
			margin: 0;
			min-height: 100vh;
			display: flex;
			flex-direction: column;
			font-family: Arial, sans-serif;
		}-->
		
		.top-bar {
            background-color: var(--primary-color);
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .main-header {
            background-color: white;
            padding: 1rem 2rem;
            border-bottom: 3px solid var(--accent-color);
        }

        .nav-menu {
            background-color: var(--secondary-color);
            padding: 1rem 2rem;
        }

        .nav-menu ul {
            list-style: none;
            display: flex;
            gap: 2rem;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        .content {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
		
		.auth-links a {
			color: #FFFFFF;
			text-decoration: none;
			margin-left: 15px;
		}

		.auth-links a:hover {
			text-decoration: underline;
		}
		
		.modal {
			display: none;
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background-color: rgba(0,0,0,0.5);
			justify-content: center;
			align-items: center;
		}
		
		.modal-content {
			background-color: white;
			padding: 20px;
			border-radius: 5px;
			width: 300px;
		}
        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-primary {
            background-color: var(--secondary-color);
            color: white;
        }

        .btn-success {
            background-color: var(--success-color);
            color: white;
        }

        .status-card {
            border: 1px solid #ddd;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }

        .table th,
        .table td {
            padding: 0.8rem;
            border: 1px solid #ddd;
            text-align: left;
        }

        .table th {
            background-color: var(--light-gray);
        }

        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .status-active {
            background-color: var(--success-color);
        }

        .status-warning {
            background-color: var(--warning-color);
        }

        .status-inactive {
            background-color: var(--danger-color);
        }

        .footer {
            background-color: var(--primary-color);
            color: white;
            padding: 2rem;
            margin-top: 2rem;
            text-align: center;
        }
		
		footer {
			background-color: var(--primary-color);
			color: white;
			text-align: center;
			padding: 15px;
			margin-top: auto;  /* Esto hace que el footer se mantenga abajo */
		}

        /* Tabs styling */
        .tab-container {
            display: none;
            padding: 2rem;
        }
		
		.hero {
            background-color: var(--light-gray);
            padding: 3rem 2rem;
            text-align: center;
        }
		
		.search-box {
            max-width: 600px;
            margin: 2rem auto;
            display: flex;
            gap: 1rem;
        }

        .search-box input {
            flex: 1;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 4px;
        }
		
		.features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            padding: 3rem 2rem;
        }

        .feature-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .tab-container.active {
            display: block;
        }
		
		.logo-container {
			display: flex;
			align-items: center;
			gap: 10px;  /* Espacio entre la imagen y el texto */
		}
		
		.gobierno-logo {
			height: 40px;  /* Ajusta este valor según el tamaño que necesites */
			width: auto;
		}
		
		.close {
			cursor: pointer;
		}
		
		.auth-links a,
		.tab-container a,
		button,
		[onclick],
		.feature-card,
		.search-box,
		.form-group button,
		[href="#inicio"],
		[href="#registro"],
		[href="#inventario"],
		[href="#reportes"] {
			cursor: pointer;
			transition: background-color 0.3s ease, opacity 0.3s ease;
		}
		
		.auth-links a:hover {
			background-color: rgba(255, 255, 255, 0.1);
			padding: 3px 6px;
			border-radius: 4px;
		}
		
		[href="#inicio"]:hover,
		[href="#registro"]:hover,
		[href="#inventario"]:hover,
		[href="#reportes"]:hover {
			background-color: rgba(97, 0, 38, 1);
			padding: 4px 8px;
			border-radius: 4px;
		}
		
		.feature-card:hover {
			background-color: rgba(0, 0, 0, 0.05);
			transform: translateY(-2px);
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
		}

		/* Efecto hover para el cuadro de búsqueda */
		.search-box:hover {
			background-color: rgba(0, 0, 0, 0.02);
			box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
		}

		/* Efecto hover para botones */
		button:hover,
		.form-group button:hover {
			opacity: 0.9;
			background-color: rgba(75, 1, 25, 1);
		}

		/* Efecto hover para las tarjetas de estado */
		.status-card:hover {
			background-color: rgba(0, 0, 0, 0.02);
			transform: translateY(-1px);
			box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
		}
		.contenido {
			flex: 1;
		}
		.tab-container {
			display: none;
		}

		.tab-container.active {
			display: block;
		}
		
    </style>
</head>
<body>
<div class="contenido">
    <div class="top-bar">
        <div class="logo-container">
			<img src="https://framework-gb.cdn.gob.mx/gobmx/img/logo_blanco.svg" alt="Logo Gobierno" class="gobierno-logo">
		</div>
        <div class="auth-links">
            <a href="#" onclick="openModal('loginModal')">Iniciar Sesión</a> 
			<a>|</a>
            <a href="#" onclick="openModal('registerModal')">Registrarse</a>
        </div>
    </div>
	
	<!-- Modal de Inicio de Sesión (NUEVO) -->
	<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('loginModal')">&times;</span>
        <h2>Iniciar Sesión</h2>
        <form action='login.php' method='POST'>
            <div class="form-group">
                <label for="email">Correo electrónico:</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="role">Seleccionar tipo de usuario:</label>
                <select id="role" required>
                    <option value="user">Usuario Normal</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>
            <button type="submit" class="btn">Iniciar Sesión</button>
        </form>
    </div>
</div>

	<!-- Modal de Registro (NUEVO) -->
	<div id="registerModal" class="modal">
		<div class="modal-content">
			<span class="close" onclick="closeModal('registerModal')">&times;</span>
			<h2>Registrarse</h2>
			<form action='registro_usuario.php' method="POST">
				<div class="form-group">
					<label for="regName">Nombre completo:</label>
					<input type="text" name="usuario_name" required>
				</div>
				<div class="form-group">
					<label for="regEmail">Correo electrónico:</label>
					<input type="email" name="usuario_email" required>
				</div>
				<div class="form-group">
					<label for="regPassword">Contraseña:</label>
					<input type="password" name="usuario_password" required>
				</div>
				<!--
				<div class="form-group">
					<label for="regConfirmPassword">Confirmar contraseña:</label>
					<input type="password" id="regConfirmPassword" required>
				</div>-->
				<button type="submit" class="btn">Registrarse</button>
			</form>
		</div>
	</div>
	
    <header class="main-header">
        <h1>Sistema Nacional de Centros de Acopio</h1>
    </header>

    <nav class="nav-menu">
        <ul>
			<li><a href="#inicio">Inicio</a></li>
            <li><a href="#registro">Registro de Centro</a></li>
            <li><a href="#inventario">Registro de Donativo/Recursos</a></li>
            <li><a href="#reportes">Reportes</a></li>
        </ul>
    </nav>
	
    <!-- Pestaña de Inicio -->
    <div id="inicio" class="tab-container active">
        <section class="hero">
            <h2>Encuentra tu Centro de Acopio más cercano</h2>
            <div class="search-box">
                <input type="text" placeholder="Ingresa tu código postal o ciudad">
                <button class="btn btn-primary">Buscar</button>
            </div>
        </section>

        <section class="features">
            <div class="feature-card">
				<h3>Registra tu Centro</h3>
				<p>Forma parte de la red nacional de centros de acopio registrados.</p>
				<button class="btn btn-primary" href="#" onclick="switchTab('registro')">Registrar ahora</button>
			</div>
            <div class="feature-card">
				<h3>Consulta Disponibilidad</h3>
				<p>Consulta la disponibilidad y datos de todos los centros.</p>
				<button id="consultarCentros" class="btn btn-primary">Consultar</button>
			</div>
            <div class="feature-card">
                <h3>Estadísticas</h3>
                <p>Accede a información actualizada sobre donaciones y distribución.</p>
                <button class="btn btn-primary" onclick="document.querySelector('[href=\"#reportes\"]').click()">Ver reportes</button>
            </div>
        </section>
    </div>
	

    <!-- Pestaña 1: Registro de Centro -->
    <div id="registro" class="tab-container">
		<div class="content">
			<div>
				<h1>Registro de Nuevo Centro de Acopio</h1>
				<br>
			</div>
			<form action="registro_centro.php" method="POST">
				<div class="form-group">
					<label>Nombre del Centro</label>
					<input type="text" name="centro_nom" placeholder="Ingrese el nombre del centro" required>
				</div>
				<div class="form-group">
					<label>Dirección</label>
					<input type="text" name="centro_ubi" placeholder="Ingrese la ubicación del centro" required>
				</div>
				<div class="form-group">
					<label>Responsable</label>
					<input type="text" name="centro_cto" placeholder="Ingrese el nombre de contacto" required>
				</div>
				<div class="form-group">
					<label>Teléfono</label>
					<input type="text" name="centro_tel" placeholder="Ingrese el teléfono de contacto" required>
				</div>
				<div class="form-group">
					<label>Capacidad Máxima (Personas)</label>
					<input type="number" name="centro_cap_max" placeholder="Ingrese la capacidad máxima de personas" required>
				</div>
				<div class="form-group">
					<label>Capacidad Actual (Personas)</label>
					<input type="number" name="centro_cap_act" placeholder="Ingrese la capacidad actual de personas">
				</div>
				<div class="form-group">
					<label>Tipo de Centro</label>
					<input type="text" name="centro_tipo" placeholder="Ingrese el tipo de centro" required>
				</div>
				<div class="form-group">
					<label>Servicios Disponibles</label>
					<textarea name="centro_svc" placeholder="Describa los servicios disponibles"></textarea>
				</div>
				<div class="form-group">
					<label>Horario de Atención</label>
					<input type="time" name="centro_hrs" required>
				</div>
				<button type="submit" class="btn btn-primary">Registrar Centro</button>
			</form>
		</div>
	</div>


    <!-- Pestaña: Control de Inventario -->
	<div id="inventario" class="tab-container">
		<div class="content">
			<div>
				<h1>Registro de Donativos de Recursos</h1>
				<br>
			</div>
			<form action="registro_inventario.php" method="POST">
				<div class="form-group">
					<label>Tipo de recurso:</label>
					<input type="text" name="recurso_tipo" placeholder="Ejemplo: Alimentos" required>
				</div>
				<div class="form-group">
					<label>Cantidad:</label>
					<input type="number" name="recurso_cant_ini" placeholder="Ingrese la cantidad en kg" required>
				</div>
				<div class="form-group">
					<label>Centro de Acopio:</label>
					<input type="number" name="rec_centro_id_fk" placeholder="ID del Centro" required>
				</div>
				<div class="form-group">
					<label>ID del Donante:</label>
					<input type="number" name="rec_donante_id_fk" placeholder="Ingrese el ID del donante" required>
				</div>
				<button type="submit" class="btn btn-primary">Registrar Recurso</button>
			</form>
		</div>
	</div>


    <!-- Pestaña 3: Solicitudes
    <div id="solicitudes" class="tab-container">
        <div class="content">
            <h2>Gestión de Solicitudes</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Solicitud</th>
                        <th>Fecha</th>
                        <th>Tipo de Ayuda</th>
                        <th>Cantidad</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>SOL-001</td>
                        <td>2024-03-08</td>
                        <td>Alimentos</td>
                        <td>100 kg</td>
                        <td><span class="status-indicator status-active"></span>Pendiente</td>
                        <td>
                            <button class="btn btn-success">Aprobar</button>
                        </td>
                    </tr>
                    <tr>
                        <td>SOL-002</td>
                        <td>2024-03-08</td>
                        <td>Medicamentos</td>
                        <td>50 kg</td>
                        <td><span class="status-indicator status-warning"></span>En Proceso</td>
                        <td>
                            <button class="btn btn-success">Aprobar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div> -->

    <!-- Pestaña 4: Distribución
    <div id="distribucion" class="tab-container">
        <div class="content">
            <h2>Control de Distribución</h2>
            <div class="form-group">
                <label>Seleccionar Ruta de Distribución</label>
                <select>
                    <option>Ruta Norte</option>
                    <option>Ruta Sur</option>
                    <option>Ruta Este</option>
                    <option>Ruta Oeste</option>
                </select>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Envío</th>
                        <th>Destino</th>
                        <th>Tipo de Ayuda</th>
                        <th>Estado</th>
                        <th>Fecha Programada</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>ENV-001</td>
                        <td>Centro Comunitario Norte</td>
                        <td>Alimentos</td>
                        <td><span class="status-indicator status-active"></span>En Tránsito</td>
                        <td>2024-03-09</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div> -->

    <!-- Pestaña 5: Reportes -->
    <div id="reportes" class="tab-container">
        <div class="content">
            <h2>Reportes y Estadísticas</h2>
            <div class="grid-container">
                <div class="status-card">
                    <h3>Donaciones Recibidas</h3>
                    <p>Total del mes: 2,500 kg</p>
                    <p>Incremento: +15% vs mes anterior</p>
                </div>
                <div class="status-card">
                    <h3>Ayuda Distribuida</h3>
                    <p>Total del mes: 2,000 kg</p>
                    <p>Beneficiarios: 500 familias</p>
                </div>
                <div class="status-card">
                    <h3>Capacidad Actual</h3>
                    <p>Utilización: 65%</p>
                    <p>Espacio disponible: 350 m³</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div>
    <footer class="footer">
        <p>© 2024 Sistema Nacional de Centros de Acopio | Gobierno de México</p>
    </footer>
</div>
    <script>
        // Simple tab navigation
        document.querySelectorAll('.nav-menu a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const tabId = e.target.getAttribute('href').substring(1);
                document.querySelectorAll('.tab-container').forEach(tab => {
                    tab.classList.remove('active');
                });
                document.getElementById(tabId).classList.add('active');
            });
        });
		function openModal(modalId) {
			document.getElementById(modalId).style.display = 'flex';
		}

		function closeModal(modalId) {
			document.getElementById(modalId).style.display = 'none';
		}

		// Cerrar modal al hacer clic fuera de él
		window.onclick = function(event) {
			if (event.target.className === 'modal') {
				event.target.style.display = 'none';
			}
		}
		
		function switchTab(tabId) {
			// Ocultar todas las pestañas
			const tabContainers = document.querySelectorAll('.tab-container');
			tabContainers.forEach(tab => {
				tab.classList.remove('active');
			});
			
			// Mostrar la pestaña seleccionada
			const selectedTab = document.getElementById(tabId);
			if (selectedTab) {
				selectedTab.classList.add('active');
			}
			
			// Actualizar la navegación activa (opcional)
			const navItems = document.querySelectorAll('.main-nav a');
			navItems.forEach(item => {
				item.classList.remove('active');
				if (item.getAttribute('href') === '#' + tabId) {
					item.classList.add('active');
				}
			});
		}

		// Modificar el HTML de la feature card para incluir el onclick
		document.addEventListener('DOMContentLoaded', function() {
			const registrarButton = document.querySelector('.feature-card a');
			if (registrarButton) {
				registrarButton.onclick = function(e) {
					e.preventDefault();
					switchTab('registro');
				};
			}
		});	
		
		// Seleccionar el botón y agregar un evento de clic
		document.getElementById('consultarCentros').addEventListener('click', function() {
			// Redirigir a la página centros-info.html
			window.location.href = 'centros-info.html';
		});
		
    </script>
	<script src="form-handler.js"></script>
	<script src="form-handler2.js"></script>
	
</body>
</html>