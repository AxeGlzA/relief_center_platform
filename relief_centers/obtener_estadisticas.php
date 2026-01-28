<?php
// Configuración de la conexión a la base de datos PostgreSQL
$host = "localhost";
$dbname = "centro_acopio";
$user = "postgres"; // Cambia a tu usuario de PostgreSQL
$password = "elenfurecido1"; // Cambia a tu contraseña de PostgreSQL

// Conexión a PostgreSQL
$conn = pg_connect("host=$host dbname=$dbname user=$user password=$password");

if (!$conn) {
    die(json_encode(["success" => false, "message" => "Error de conexión a la base de datos"]));
}

// Consulta SQL para obtener el número total de donaciones por centro y detalles de cada donación
$sql = "SELECT c.centro_id, c.centro_nom, c.centro_ubi, 
               (SELECT COUNT(*) FROM recursos WHERE rec_centro_id_fk = c.centro_id) AS total_donaciones,
               d.donante_nom, r.recurso_tipo, r.recurso_cant_ini, r.recurso_cant_act
        FROM centros_acopio c
        LEFT JOIN recursos r ON c.centro_id = r.rec_centro_id_fk
        LEFT JOIN donantes d ON r.rec_donante_id_fk = d.donante_id
        ORDER BY c.centro_id";

$result = pg_query($conn, $sql);

if (!$result) {
    die(json_encode(["success" => false, "message" => "Error en la consulta: " . pg_last_error($conn)]));
}

$centros = [];
while ($row = pg_fetch_assoc($result)) {
    $centro_id = $row["centro_id"];
    
    // Verifica si el centro ya existe en el arreglo, si no, inicialízalo
    if (!isset($centros[$centro_id])) {
        $centros[$centro_id] = [
            "centro_nom" => $row["centro_nom"],
            "centro_ubi" => $row["centro_ubi"],
            "total_donaciones" => $row["total_donaciones"],
            "donaciones" => []
        ];
    }
    
    // Agrega los detalles de la donación al centro correspondiente
    $centros[$centro_id]["donaciones"][] = [
        "donante_nom" => $row["donante_nom"],
        "recurso_tipo" => $row["recurso_tipo"],
        "recurso_cant_ini" => $row["recurso_cant_ini"],
        "recurso_cant_act" => $row["recurso_cant_act"]
    ];
}

// Devuelve los datos en formato JSON
echo json_encode(["success" => true, "centros" => array_values($centros)]);

// Cierra la conexión a la base de datos
pg_close($conn);
?>
