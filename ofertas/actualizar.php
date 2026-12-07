<?php 
include("../includes/db.php");

$id= $_POST["id"];
$id_empresas = $_POST["id_empresas"];
$oferta = $_POST["oferta"];
$descripcion = $_POST["descripcion"];
$fechaInicio = $_POST["fechaIni"];
$fechaFin = $_POST["fechasFin"];
$estado = $_POST["estado"];
$fecha = date("Y-m-d H:i:s");


$sql= "UPDATE ofertas SET 

id_empresas = '$id_empresas',
oferta='$oferta',
descripcion='$descripcion',
fechaIni='$fechaInicio',
fechasFin='$fechaFin',
estado='$estado',
updated_at='$fecha'

WHERE id = '$id'";

mysqli_query($conexion,$sql);
header("Location:listado.php?mensaje=actualizado");
exit;
?>