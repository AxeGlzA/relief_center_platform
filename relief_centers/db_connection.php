<?php
// Datos de la base de datos
$host = 'localhost';     // Cambia esto si tu base de datos está en otro host
$dbname = 'centro_acopio'; // Nombre de tu base de datos
$user = 'postgres';      // Usuario de PostgreSQL
$password = 'Amoamifamilia1'; // Contraseña de PostgreSQL

// Crear la conexión
try {
    // Establecer la conexión con la base de datos usando PDO
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Habilitar el manejo de errores
} catch (PDOException $e) {
    // Si hay un error, mostrarlo
    die("Error al conectar a PostgreSQL: " . $e->getMessage());
}
?>

