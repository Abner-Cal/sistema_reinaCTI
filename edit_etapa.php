<?php
include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripción'];

$sql = "UPDATE etapa SET nombre='$nombre', descripción='$descripcion' WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    header("Location: crud_etapas.php"); // Regresar al listado
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
