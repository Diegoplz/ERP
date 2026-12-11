<?php 
include("../includes/db.php");
include("../includes/permisos.php");

soloAdministrador();

$id= $_GET["id"];

$sql = "DELETE FROM alumnos WHERE id=$id";

mysqli_query($conexion,$sql);
header("Location:listado.php?mensaje=eliminado");
exit;
?>