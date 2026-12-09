<?php 
include("../includes/db.php");

$usuario =$_POST["usuario"];
$password =$_POST["password"];
$role= $_POST["role"];
$id_role =$_POST["id_role"];
$email =$_POST["email"];


$sql= 
"INSERT INTO `usuarios`(`usuario`, `password`, `id_role`, `email`, `created_at`, `updated_at`) 
VALUES ('$usuario','$password','$id_role', '$email', NOW(), NOW())";

$conexion-> query($sql);

header("Location:listado.php?mensaje=insertado");
exit;
?>