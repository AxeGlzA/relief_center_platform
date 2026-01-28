<?php
// Incluir el archivo de conexión a la base de datos
include 'db_connection.php';

// Inicializar variables
$resultados = [];
$error = '';
$ubicacion = '';

// Si se envía el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['ubicacion']) && !empty($_POST['ubicacion'])) {
        $ubicacion = $_POST['ubicacion'];

        // Consulta a la base de datos
        try {
            $query = $pdo->prepare("
                SELECT * 
                FROM centros_acopio 
                WHERE centro_ubi ILIKE :ubicacion
                ORDER BY centro_cap_act DESC
            ");
            $query->execute(['ubicacion' => '%' . $ubicacion . '%']);
            $resultados = $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = "Error en la consulta: " . $e->getMessage();
        }
    } else {
        $error = "Por favor, ingresa una ubicación válida.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Búsqueda de Centros de Acopio</title>
    <style>
        /* CSS para el diseño */
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .search-box input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .search-box button {
            padding: 10px 20px;
            background-color: #13322B;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-box button:hover {
            background-color: #0b261f;
        }
        .resultados-container {
            margin-top: 20px;
        }
        .resultado-item {
            padding: 15px;
            margin-bottom: 10px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .resultado-item h3 {
            margin-bottom: 5px;
            color: #13322B;
        }
        .error,
        .sin-resultados {
            color: #e74c3c;
            text-align: center;
        }
        .btn-back {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 20px;
            background-color: #9D2449;
            color: white;
            border: none;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-back:hover {
            background-color: #7c1d3a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Búsqueda de Centros de Acopio</h1>

        <!-- Formulario de búsqueda -->
        <form method="POST" class="search-box">
            <input type="text" name="ubicacion" placeholder="Ingresa tu código postal o ciudad" value="<?php echo htmlspecialchars($ubicacion); ?>" required>
            <button type="submit">Buscar</button>
        </form>

        <!-- Mostrar resultados o mensajes -->
        <div class="resultados-container">
            <?php if ($error): ?>
                <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <?php elseif ($resultados): ?>
                <h2>Resultados encontrados:</h2>
                <?php foreach ($resultados as $centro): ?>
                    <div class="resultado-item">
                        <h3><?php echo htmlspecialchars($centro['centro_nom']); ?></h3>
                        <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($centro['centro_ubi']); ?></p>
                        <p><strong>Servicio:</strong> <?php echo htmlspecialchars($centro['centro_svc']); ?></p>
                        <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($centro['centro_tel']); ?></p>
                        <p><strong>Capacidad actual:</strong> <?php echo htmlspecialchars($centro['centro_cap_act']); ?> de <?php echo htmlspecialchars($centro['centro_cap_max']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                    <p class="sin-resultados">No se encontraron centros de acopio en la ubicación especificada.</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Botón para regresar a la página anterior -->
        <button class="btn-back" onclick="window.history.back()">Regresar</button>
    </div>
</body>
</html>
