<?php
include("../includes/db.php");

$usuario =$_POST["usuario"];
$password =$_POST["password"];
$id_role =$_POST["id_role"];
$email =$_POST["email"];


$sql= 
"INSERT INTO `usuarios`(`usuario`, `password`, `id_role`, `email`, `created_at`, `updated_at`) 
VALUES ('$usuario','$password','$id_role', '$email', NOW(), NOW())";

if (!mysqli_query($conexion, $sql)) {
    die("Error SQL: " . mysqli_error($conexion));
}

header("Location:listado.php?mensaje=insertado");
exit;
?>