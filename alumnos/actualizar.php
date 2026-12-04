<?php 
include("../includes/db.php");

$id= $_POST["id"];
$nombre= $_POST["nombre"];
$apellidos= $_POST["apellidos"];
$fecha= date("Y-m-d H:i:s");


$sql= "UPDATE alumnos SET 

nombre = '$nombre',
apellidos = '$apellidos',
updated_at = '$fecha' 
WHERE id = $id";

mysqli_query($conexion,$sql);
header("Location:listado.php?mensaje=actualizado");
exit;
?>