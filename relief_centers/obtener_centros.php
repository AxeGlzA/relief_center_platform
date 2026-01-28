<?php
// Incluir la conexión a la base de datos
require 'db_connection.php';

try {
    // Consulta para obtener todos los datos excepto `centro_id`
    $sql = "SELECT centro_nom, centro_ubi, centro_svc, centro_tel, centro_cto, centro_cap_max, centro_cap_act, centro_tipo, centro_hrs FROM centros_acopio";
    $stmt = $pdo->query($sql);

    // Obtener los resultados
    $centros = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Devolver los resultados como JSON
    echo json_encode([
        'success' => true,
        'centros' => $centros
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener los datos: ' . $e->getMessage()
    ]);
}
?>
