<?php 
$ruta="../";

include("../includes/sesion.php");
include("../includes/db.php");

$id=$_GET["id"];

$sql="SELECT * FROM alumnos WHERE id=$id";

$resultado=mysqli_query($conexion,$sql);
$fila= mysqli_fetch_assoc($resultado);// fila contendra todos los datos del usuario
if($_SESSION["id_role"] == 3){
    if($fila["id_usuarios"] != $_SESSION["id"]){
        header("Location: listado.php");
        exit;
    }
}
?>

<!doctype html>
<html lang="es">

<?php include("../includes/head.php"); ?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper"> 
    <?php include("../includes/header.php"); ?> 
    <?php include("../includes/sidebar.php"); ?>

    <main class="app-main">      
        <form action="actualizar.php" method="POST" enctype="multipart/form-data">
    
    <input type="hidden" name="id" value="<?php echo $fila["id"]; ?>">
    

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?php echo $fila["nombre"]; ?>">
    </div>

    <div class="mb-3">
        <label>Apellidos</label>
        <input type="text" name="apellidos" class="form-control" value="<?php echo $fila["apellidos"]; ?>">
    </div>

    <div class="mb-3">
        <label>Nueva fotografía</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
        <?php if($fila["foto"]!=""){ ?>
        <br>
        <img src="../uploads/fotos/<?php echo $fila["foto"];?>" 
        width="120" class="img-thumbnail">
        <?php } ?>
        
    </div>

    <div class="mb-3">
        <label>Nuevo CV</label>
        <input type="file" name="cv" class="form-control" accept=".pdf">
    </div>

    <button class="btn btn-success">
        Guardar
    </button>

    <a href="listado.php" class="btn btn-secondary">
        Cancelar
    </a>

</form>
    </main>  
    
    <?php include("../includes/footer.php"); ?>  
  </div>
    <?php include("../includes/scripts.php"); ?>
</body>
</html>
