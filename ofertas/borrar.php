<?php 
include("../includes/db.php");
include("../includes/permisos.php");

administradorOEmpresa();

$id= $_GET["id"];

$sql = "DELETE FROM ofertas WHERE id=$id";

$conexion->query($sql);
header("Location:listado.php?mensaje=eliminado");
exit;
?>