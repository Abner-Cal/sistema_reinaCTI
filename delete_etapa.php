<?php  
include("conexion.php");


$id = $_GET['id'];

$sql = "DELETE FROM etapa WHERE id='$id' ";

$elim = mysqli_query($conn, $sql);

if($elim){
    header("location: crud_etapas.php");
}


?>