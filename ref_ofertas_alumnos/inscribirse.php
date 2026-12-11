<?php
$ruta = "../";
include("../includes/sesion.php");
include("../includes/db.php");
// Solo los alumnos pueden inscribirse
if($_SESSION["id_role"] != 3){
    header("Location: ../ofertas/listado.php");
    exit;
}
// Oferta seleccionada
$id_ofertas = $_GET["id"];
// Usuario conectado
$idUsuario = $_SESSION["id"];
// Buscar el alumno asociado al usuario
$sqlAlumno = "SELECT id FROM alumnos WHERE id_usuarios = '$idUsuario'";
$resultadoAlumno = mysqli_query($conexion, $sqlAlumno);
$alumno = mysqli_fetch_assoc($resultadoAlumno);
$id_alumnos = $alumno["id"];
// Comprobar si ya está inscrito
$sqlExiste = "SELECT id FROM ref_ofertas_alumnos WHERE id_alumnos = '$id_alumnos' AND id_ofertas = '$id_ofertas'";
$resultadoExiste = mysqli_query($conexion, $sqlExiste);
if(mysqli_num_rows($resultadoExiste) > 0){
    header("Location: ../ofertas/listado.php?mensaje=ya_inscrito");
    exit;
}
$fecha = date("Y-m-d H:i:s");
// Insertar inscripción
$sql = "INSERT INTO ref_ofertas_alumnos
        (id_alumnos,id_ofertas,created_at,updated_at)
        VALUES
        ('$id_alumnos','$id_ofertas','$fecha','$fecha')";
mysqli_query($conexion,$sql);
header("Location: ../ofertas/listado.php?mensaje=inscrito");
exit;