<?php 
include("../includes/db.php");
include("../includes/permisos.php");

administradorOEmpresa();

$id_empresas =$_POST["id_empresas"];
$oferta =$_POST["oferta"];
$descripcion =$_POST["descripcion"];
$fecha_inicio =$_POST["fechaIni"];
$fecha_fin =$_POST["fechasFin"];
$estado =$_POST["estado"];

$fecha = date("Y-m-d H:i:s");


$sql= 
"INSERT INTO `ofertas`(`id_empresas`, `oferta`, `descripcion`,  `fechaIni`, `fechasFin`, `estado`, `created_at`, `updated_at`) 
VALUES ('$id_empresas','$oferta','$descripcion','$fecha_inicio','$fecha_fin','$estado','$fecha','$fecha')";

mysqli_query($conexion,$sql);

header("Location:listado.php?mensaje=insertado");
exit;
?>