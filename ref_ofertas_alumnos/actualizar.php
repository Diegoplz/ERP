<?php 
include("../includes/db.php");

$id= $_POST["id"];
$id_alumnos = $_POST["id_alumnos"];
$id_ofertas = $_POST["id_ofertas"];

$fecha = date("Y-m-d H:i:s");


$sql= "UPDATE ref_ofertas_alumnos SET 

id_alumnos = '$id_alumnos',
id_ofertas = '$id_ofertas',

updated_at = '$fecha'

WHERE id = '$id'";

mysqli_query($conexion,$sql);
header("Location:listado.php?mensaje=actualizado");
exit;
?>