<?php
require 'db_connection.php';

session_start();
$email = $_POST['email'];
$pass = $_POST['password'];
$user = $_POST['login'];

try {
	if ($user == 'admin'){
		// Preparar y ejecutar la consulta
		$query = "SELECT * FROM administradores WHERE administrador_email = :email AND administrador_password = :password";
		$stmt = $pdo->prepare($query);
		$stmt->bindParam(':email', $email, PDO::PARAM_STR);
		$stmt->bindParam(':password', $pass, PDO::PARAM_STR);
		$stmt->execute();

		// Contar cuántos resultados hay
		$cantidad = $stmt->rowCount();

		if ($cantidad > 0) {
			$_SESSION['administrador_email'] = $email;
			header("Location: adminView.html");
			exit();
		} else {
			echo "Datos incorrectos";
		}
	}
	elseif ($user == 'user'){
		// Preparar y ejecutar la consulta
		$query = "SELECT * FROM usuarios WHERE usuario_email = :email AND usuario_password = :password";
		$stmt = $pdo->prepare($query);
		$stmt->bindParam(':email', $email, PDO::PARAM_STR);
		$stmt->bindParam(':password', $pass, PDO::PARAM_STR);
		$stmt->execute();

		// Contar cuántos resultados hay
		$cantidad = $stmt->rowCount();

		if ($cantidad > 0) {
			$_SESSION['usuario_email'] = $email;
			header("Location: usuarioView.html");
			exit();
		} else {
			echo "Datos incorrectos";
		}
	}
} catch (PDOException $e) {
    // Manejo de errores
    echo "Error en la consulta: " . $e->getMessage();
}
?>
