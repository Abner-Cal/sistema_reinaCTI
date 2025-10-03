<?php
include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$carrera = $_POST['carrera'];
$descripcion = $_POST['descripción'];
$frase = $_POST['frase'];

if (isset($_FILES['fotografia']) && $_FILES['fotografia']['error'] === UPLOAD_ERR_OK) {
    // Si subió nueva foto
    $fotoTmp = $_FILES["fotografia"]["tmp_name"];
    $fotoNombre = uniqid() . "_" . basename($_FILES["fotografia"]["name"]);
    $rutaDestino = "IMAGES/" . $fotoNombre;

    if (move_uploaded_file($fotoTmp, $rutaDestino)) {
        // Obtener foto anterior para borrarla (opcional)
        $sql_old = "SELECT fotografia FROM candidatas WHERE id_candidata=$id";
        $res = mysqli_query($conn, $sql_old);
        $old = mysqli_fetch_assoc($res);

        if ($old['fotografia'] && file_exists("IMAGES/" . $old['fotografia'])) {
            unlink("uploads/" . $old['fotografia']); // Borrar la vieja
        }

        // Actualizar con nueva foto
        $sql = "UPDATE candidatas 
                SET nombre='$nombre', carrera='$carrera', descripción='$descripcion', frase='$frase', fotografia='$fotoNombre'
                WHERE id_candidata=$id";
    } else {
        die("Error al subir la nueva foto.");
    }
} else {
    // Si no cambió la foto
    $sql = "UPDATE candidatas 
            SET nombre='$nombre', carrera='$carrera', descripción='$descripcion', frase='$frase'
            WHERE id_candidata=$id";
}

if (mysqli_query($conn, $sql)) {
    header("Location: crud_candidatas.php"); // Regresar al listado
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
