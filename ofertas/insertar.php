<?php 
include("../includes/sesion.php");
include("../includes/db.php");


if($_SESSION["id_role"] == 1){
    // Administrador
    $id_empresas = $_POST["id_empresas"];
}else{
    // Empresa
    $idUsuario = $_SESSION["id"];
    $sqlEmpresa = "SELECT id FROM empresas WHERE id_usuarios = '$idUsuario'";
    $resultadoEmpresa = mysqli_query($conexion, $sqlEmpresa);
    $empresa = mysqli_fetch_assoc($resultadoEmpresa);
    $id_empresas = $empresa["id"];
}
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