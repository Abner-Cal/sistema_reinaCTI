<?php
include("conexion.php"); // tu conexión

// Variables del formulario
$nombre = $_POST['nombre'];
$carrera = $_POST['carrera'];
$descripcion = $_POST['descripción'];
$frase = $_POST['frase'];

// Manejo de la foto
$foto = $_FILES['fotografia']['name'];
$tmp = $_FILES['fotografia']['tmp_name'];

// Carpeta de destino
$carpeta = "IMAGES/";

// Crear nombre único para evitar duplicados
$nombreFoto = uniqid() . "_" . basename($foto);

// Mover la foto a la carpeta
if (move_uploaded_file($tmp, $carpeta . $nombreFoto)) {
    // Guardar ruta en BD
    $sql = "INSERT INTO candidatas (fotografia, nombre, carrera,frase, descripción) 
            VALUES ('$nombreFoto', '$nombre', '$carrera','$frase', '$descripcion')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Candidata agregada correctamente'); window.location='crud_candidatas.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Error al subir la foto.";
}
?>
