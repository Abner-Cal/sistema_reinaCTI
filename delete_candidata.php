<?php  
include("conexion.php");


$id = $_GET['id'];

$sql = "DELETE FROM candidatas WHERE id_candidata='$id' ";

$elim = mysqli_query($conn, $sql);

if($elim){
    header("location: crud_candidatas.php");
}


?>