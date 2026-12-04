<?php 
include("../includes/db.php");
$id= $_POST["id"];
$sql = "SELECT * FROM alumnos WHERE id=$id";
$resultado=mysqli_query($conexion,$sql);
$alumno= mysqli_fetch_assoc($resultado);// fila contendra todos los datos del usuario


$nombre= $_POST["nombre"];
$apellidos= $_POST["apellidos"];
$foto=$alumno["foto"];
$cv=$alumno["cv"];
//Foto
if($_FILES["foto"]["name"] !=""){
    if($foto != "" && file_exists("../uploads/fotos/".$foto)){
        unlink("../uploads/fotos/".$foto);
    }
    $foto= time() . "_" . $_FILES["foto"]["name"];
    move_uploaded_file($_FILES["foto"]["tmp_name"], "../uploads/fotos/" . $foto);
}

if($_FILES["cv"]["name"] !=""){
    if($cv != "" && file_exists("../uploads/cv/".$cv)){
        unlink("../uploads/cv/".$cv);
    }
    $cv= time() . "_" . $_FILES["cv"]["name"];
    move_uploaded_file($_FILES["cv"]["tmp_name"], "../uploads/cv/" . $cv);
}
$fecha= date("Y-m-d H:i:s");


$sql= "UPDATE alumnos SET 

nombre = '$nombre',
apellidos = '$apellidos',
foto='$foto',
cv='$cv',
updated_at = '$fecha' 
WHERE id = $id";

mysqli_query($conexion,$sql);
header("Location:listado.php?mensaje=actualizado");
exit;
?>