<?php
$ruta="../";
include("../includes/sesion.php");
include("../includes/db.php");
include("../includes/permisos.php");

soloAdministrador()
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
        $sqlUsuarios= "SELECT * FROM usuarios WHERE id_role = 2 ORDER BY usuario ASC";
        $resultadoUsuarios = mysqli_query($conexion, $sqlUsuarios)
        ?>      
        <form action="insertar.php" method="POST">

    <div class="mb-3">
        <label>Nombre comercial</label>
        <input type="text" name="nombre_comercial" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Razón social</label>
        <input type="text" name="razon_social" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Cif</label>
        <input type="text" name="cif" class="form-control">
    </div>

    <div class="mb-3">
        <label>Dirección</label>
        <input type="text" name="direccion" class="form-control">
    </div>

    <div class="mb-3">
        <label>Código Postal</label>
        <input type="text" name="codigopostal" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>
    
    <div class="mb-3">
        <label>Usuarios</label>
        <select name= "id_usuarios" class="form-control" required>
            <option value="">Selecciona un usuario</option>
            <?php while($usuario= mysqli_fetch_assoc($resultadoUsuarios)){?>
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