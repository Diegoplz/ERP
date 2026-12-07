<?php 
include("../includes/db.php");

$id_alumnos =$_POST["id_alumnos"];
$id_ofertas =$_POST["id_ofertas"];

$fecha = date("Y-m-d H:i:s");


$sql="INSERT INTO ref_ofertas_alumnos(id_alumnos, id_ofertas, created_at, updated_at) 
VALUES ('$id_alumnos','$id_ofertas','$fecha','$fecha')";

mysqli_query($conexion, $sql);

header("Location:listado.php?mensaje=insertado");
exit;
?>