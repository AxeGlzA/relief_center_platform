<?php
// Incluir la conexión a la base de datos
require 'db_connection.php';  // Asegúrate de que la conexión esté funcionando

// Verificar si se recibieron datos del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos enviados desde el formulario
    $usuario_name = $_POST['usuario_name'] ?? null;
    $usuario_email = $_POST['usuario_email'] ?? null;
    $usuario_password = $_POST['usuario_password'] ?? null;

    // Verificar que los campos obligatorios no estén vacíos
    if ($usuario_name && $usuario_email && $usuario_password) {
        try {
            // Realizar la inserción en la base de datos y obtener el ID del nuevo registro
            $sql = "INSERT INTO usuarios (usuario_name, usuario_email, usuario_password)
                    VALUES (:usuario_name, :usuario_email, :usuario_password)
                    RETURNING usuario_id";  // Devuelve el id generado automáticamente

            // Preparar y ejecutar la consulta
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':usuario_name', $usuario_name);
            $stmt->bindParam(':usuario_email', $usuario_email);
            $stmt->bindParam(':usuario_password', $usuario_password);

            // Ejecutar la consulta
            $stmt->execute();

            // Obtener el ID del nuevo centro registrado
            $newId = $stmt->fetch(PDO::FETCH_ASSOC)['usuario_id'];

            // Enviar una respuesta exitosa en formato JSON con el ID del centro
            echo json_encode([
                'success' => true,
                'id' => $newId,  // El ID del usuario registrado
                'message' => '¡Usuario registrado exitosamente!'
				
            ]);
        } catch (PDOException $e) {
            // En caso de error, enviar un mensaje de error en formato JSON
            echo json_encode([
                'success' => false,
                'message' => 'Error al registrar el usuario: ' . $e->getMessage()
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




