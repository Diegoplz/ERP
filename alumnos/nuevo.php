<?php
$ruta="../";
include("../includes/sesion.php");
include("../includes/db.php");
include("../includes/permisos.php");

soloAdministrador();
?>

<!doctype html>
<html lang="es">

<?php include("../includes/head.php"); ?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper"> 
    <?php include("../includes/header.php"); ?> 
    <?php include("../includes/sidebar.php"); ?>

    <main class="app-main">
        <?php
        $sqlUsuarios = "SELECT * FROM usuarios WHERE id_role = 3 ORDER BY usuario ASC";
        $resultadoUsuarios = mysqli_query($conexion, $sqlUsuarios);
        ?>
        <form action="insertar.php" method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Apellidos</label>
        <input type="text" name="apellidos" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Fotografía</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <div class="mb-3">
        <label>Curriculum Vitae</label>
        <input type="file" name="cv" class="form-control">
    </div>

    <div class="mb-3">
        <label>Usuario</label>
        <select name="id_usuarios" class="form-control" required>
            <option value="">Seleccione un usuario</option>
            <?php while($usuario = mysqli_fetch_assoc($resultadoUsuarios)){ ?>
                <option value="<?php echo $usuario["id"]; ?>">
                    <?php echo $usuario["usuario"]; ?>
                </option>
            <?php } ?>
        </select>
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