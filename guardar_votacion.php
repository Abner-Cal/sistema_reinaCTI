<?php
session_start();
include("conexion.php");

header('Content-Type: application/json');

// Verificar si es jurado válido
if (!isset($_SESSION['id_jurado'])) {
    echo json_encode(["status" => "error", "message" => "Sesión no válida"]);
    exit;
}

$id_jurado    = $_SESSION['id_jurado'];
$id_candidata = $_POST['id_candidata'] ?? null;
$id_etapa     = $_POST['id_etapa'] ?? null;
$puntaje      = $_POST['puntaje'] ?? null;

// Validar datos
if ($id_candidata && $id_etapa && $puntaje !== null) {
    $sql = "INSERT INTO votacion (id_jurado, id_candidata, id_etapa, puntaje) 
            VALUES ('$id_jurado', '$id_candidata', '$id_etapa', '$puntaje')";
    
    if ($conn->query($sql)) {
        echo json_encode(["status" => "ok", "message" => "✅ Puntuación enviada"]);
    } else {
        echo json_encode(["status" => "error", "message" => "❌ Error al guardar puntaje"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "❌ Faltan datos"]);
}
?>
