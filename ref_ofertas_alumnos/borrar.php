<?php 
include("../includes/db.php");

$id= $_GET["id"];

$sql = "DELETE FROM ref_ofertas_alumnos WHERE id=$id";

mysqli_query($conexion,$sql);
header("Location:listado.php?mensaje=eliminado");
exit;
?>