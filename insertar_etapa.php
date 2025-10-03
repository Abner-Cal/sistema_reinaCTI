<?php 

include("conexion.php");


$id = null;
$nombre=$_POST['nombre'];
$descripcion=$_POST['descripción'];

$sql = "INSERT INTO etapa VALUES ('$id','$nombre','$descripcion')";
$query = mysqli_query($conn,$sql);

if($query){
    header("location: crud_etapas.php");
}

?>