<?php 
include("../includes/db.php");

$nombre =$_POST["nombre"];
$apellidos =$_POST["apellidos"];
$foto="";
$cv="";
$ide_usuario=1;
$fecha=date("Y-m-d H:i:s");




$sql= 
"INSERT INTO `alumnos`(`nombre`, `apellidos`, `foto`, `cv`, `id_usuarios`, `created_at`, `updated_at`) 
VALUES ('$nombre','$apellidos','$foto','$cv','$ide_usuario','$fecha','$fecha')";

mysqli_query($conexion,$sql);

header("Location:listado.php?mensaje=insertado");
exit;
?>