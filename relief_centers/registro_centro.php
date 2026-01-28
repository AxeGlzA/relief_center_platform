<?php
// Incluir la conexión a la base de datos
require 'db_connection.php';  // Asegúrate de que la conexión esté funcionando

// Verificar si se recibieron datos del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos enviados desde el formulario
    $centro_nom = $_POST['centro_nom'] ?? null;
    $centro_ubi = $_POST['centro_ubi'] ?? null;
    $centro_svc = $_POST['centro_svc'] ?? null;
    $centro_tel = $_POST['centro_tel'] ?? null;
    $centro_cto = $_POST['centro_cto'] ?? null;
    $centro_cap_max = $_POST['centro_cap_max'] ?? null;
    $centro_cap_act = $_POST['centro_cap_act'] ?? 0;  // Si no se pasa, lo ponemos en 0 por defecto
    $centro_tipo = $_POST['centro_tipo'] ?? null;
    $centro_hrs = $_POST['centro_hrs'] ?? null;

    // Verificar que los campos obligatorios no estén vacíos
    if ($centro_nom && $centro_ubi && $centro_tel && $centro_tipo) {
        try {
            // Realizar la inserción en la base de datos y obtener el ID del nuevo registro
            $sql = "INSERT INTO centros_acopio (centro_nom, centro_ubi, centro_svc, centro_tel, centro_cto, centro_cap_max, centro_cap_act, centro_tipo, centro_hrs)
                    VALUES (:centro_nom, :centro_ubi, :centro_svc, :centro_tel, :centro_cto, :centro_cap_max, :centro_cap_act, :centro_tipo, :centro_hrs)
                    RETURNING centro_id";  // Devuelve el id generado automáticamente

            // Preparar y ejecutar la consulta
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':centro_nom', $centro_nom);
            $stmt->bindParam(':centro_ubi', $centro_ubi);
            $stmt->bindParam(':centro_svc', $centro_svc);
            $stmt->bindParam(':centro_tel', $centro_tel);
            $stmt->bindParam(':centro_cto', $centro_cto);
            $stmt->bindParam(':centro_cap_max', $centro_cap_max, PDO::PARAM_INT);
            $stmt->bindParam(':centro_cap_act', $centro_cap_act, PDO::PARAM_INT);
            $stmt->bindParam(':centro_tipo', $centro_tipo);
            $stmt->bindParam(':centro_hrs', $centro_hrs);

            // Ejecutar la consulta
            $stmt->execute();

            // Obtener el ID del nuevo centro registrado
            $newId = $stmt->fetch(PDO::FETCH_ASSOC)['centro_id'];

            // Enviar una respuesta exitosa en formato JSON con el ID del centro
            echo json_encode([
                'success' => true,
                'id' => $newId,  // El ID del centro registrado
                'message' => '¡Centro registrado exitosamente!'
            ]);
        } catch (PDOException $e) {
            // En caso de error, enviar un mensaje de error en formato JSON
            echo json_encode([
                'success' => false,
                'message' => 'Error al registrar el centro: ' . $e->getMessage()
            ]);
        }
    } else {
        // Si faltan campos obligatorios, devolver un mensaje de error
        echo json_encode([
            'success' => false,
            'message' => 'Por favor, complete todos los campos obligatorios.'
        ]);
    }
}
?>




