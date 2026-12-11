<?php 
include("../includes/db.php");
include("../includes/permisos.php");

soloAdministrador();

$nombre =$_POST["nombre"];
$apellidos =$_POST["apellidos"];
$foto="";
$cv="";
//Foto
if($_FILES["foto"]["name"] != ""){
    $foto= time() . "_" . $_FILES["foto"]["name"];
    move_uploaded_file($_FILES["foto"]["tmp_name"], "../uploads/fotos/" . $foto);
}
//cv
if($_FILES["cv"]["name"] != ""){
    $cv= time() . "_" . $_FILES["cv"]["name"];
    move_uploaded_file($_FILES["cv"]["tmp_name"], "../uploads/cv/" . $cv);
}
$id_usuarios=$_POST["id_usuarios"];
$fecha=date("Y-m-d H:i:s");

$sql= 
"INSERT INTO `alumnos`(`nombre`, `apellidos`, `foto`, `cv`, `id_usuarios`, `created_at`, `updated_at`) 
VALUES ('$nombre','$apellidos','$foto','$cv','$id_usuarios','$fecha','$fecha')";

mysqli_query($conexion,$sql);

header("Location:listado.php?mensaje=insertado");
exit;
?>