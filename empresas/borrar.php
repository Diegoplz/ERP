<?php 
include("../includes/db.php");
include("../includes/permisos.php");

soloAdministrador();

$id= $_GET["id"];

$sql = "DELETE FROM empresas WHERE id=$id";

$conexion->query($sql);
header("Location:listado.php?mensaje=eliminado");
exit;
?>