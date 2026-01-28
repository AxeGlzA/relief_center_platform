<?php
// Incluir conexión a la base de datos
require 'db_connection.php';

// Verificar si se recibieron datos del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recurso_tipo = $_POST['recurso_tipo'] ?? null;
    $recurso_cant_ini = $_POST['recurso_cant_ini'] ?? null;
    $rec_centro_id_fk = $_POST['rec_centro_id_fk'] ?? null;
    $rec_donante_id_fk = $_POST['rec_donante_id_fk'] ?? null;

    // Verificar que todos los campos estén completos
    if ($recurso_tipo && $recurso_cant_ini && $rec_centro_id_fk && $rec_donante_id_fk) {
        try {
            // Ajustar la consulta para asignar recurso_cant_act igual a recurso_cant_ini
            $query = "INSERT INTO Recursos (recurso_tipo, recurso_cant_ini, recurso_cant_act, rec_centro_id_fk, rec_donante_id_fk)
                      VALUES (:recurso_tipo, :recurso_cant_ini, :recurso_cant_ini, :rec_centro_id_fk, :rec_donante_id_fk)
					  RETURNING recurso_id";

            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':recurso_tipo', $recurso_tipo);
            $stmt->bindParam(':recurso_cant_ini', $recurso_cant_ini, PDO::PARAM_INT);
            $stmt->bindParam(':rec_centro_id_fk', $rec_centro_id_fk);
            $stmt->bindParam(':rec_donante_id_fk', $rec_donante_id_fk);
            $stmt->execute();
            
            // Obtener el ID del nuevo recurso registrado
            $newId = $stmt->fetch(PDO::FETCH_ASSOC)['recurso_id'];
            
            // Enviar una respuesta exitosa en formato JSON con el ID del recurso
            echo json_encode([
                'success' => true,
                'id' => $newId,  // El ID del recurso registrado
                'message' => '¡Recurso registrado exitosamente!'
            ]);
        } catch (PDOException $e) {
            // En caso de error, enviar un mensaje de error en formato JSON
            echo json_encode([
                'success' => false,
                'message' => 'Error al registrar el recurso: ' . $e->getMessage()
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


