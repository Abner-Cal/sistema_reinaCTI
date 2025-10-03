<?php
session_start();
include("conexion.php");

$usuario    = $_POST['usuario'] ?? ''; 
$contrasena = $_POST['clave'] ?? ''; 

$sql = "SELECT u.id, u.usuario, u.clave, u.rol_id, r.nombre_rol
        FROM usuarios u 
        INNER JOIN roles r ON u.rol_id = r.id
        WHERE u.usuario = '$usuario' AND u.clave = '$contrasena'
        LIMIT 1"; 

$query = mysqli_query($conn, $sql); 

if (mysqli_num_rows($query) > 0) {
    $filas  = mysqli_fetch_assoc($query); 
    $idUser = $filas['id'];       // este será el id_jurado si es jurado
    $nombre = $filas['usuario']; 
    $rolId  = $filas['rol_id']; 
    $rol    = $filas['nombre_rol']; 

    if ($rolId == 1) { // Supongamos que rol_id = 1 es Admin
        $_SESSION['id_admin'] = $idUser;
        $_SESSION['usuario']  = $nombre;
        header("Location: interfaz_admin.php"); 
        exit();

    } elseif ($rolId == 2) { // rol_id = 2 es Jurado
        $_SESSION['id_jurado'] = $idUser; 
        $_SESSION['usuario']   = $nombre;

        header("Location: pan_jurado.php"); 
        exit();
    } else {
        echo "<script>alert('Rol no autorizado'); window.location='login.php';</script>"; 
    }
} else {
    echo "<script>alert('Usuario o contraseña incorrectos'); window.location='login.php';</script>"; 
}
?>
