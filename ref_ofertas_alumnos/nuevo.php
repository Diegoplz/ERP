<?php
$ruta="../";
include("../includes/sesion.php");
include("../includes/db.php")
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
    $sqlAlumnos= "SELECT * FROM alumnos ORDER BY nombre ASC";
    $resultadoAlumnos= mysqli_query($conexion, $sqlAlumnos);

    $sqlOfertas= "SELECT * FROM ofertas ORDER BY oferta ASC"; 
    $resultadoOfertas= mysqli_query($conexion, $sqlOfertas);
    ?> 
        <form action="insertar.php" method="POST">

    <div class="mb-3">
        <label>Alumno</label>
        <select name="id_alumnos" class="form-control" require>
            <option value="">Seleccione un alumno</option>
            <?php while($alumno= mysqli_fetch_assoc($resultadoAlumnos)){ ?>
            <option value="<?php echo $alumno["id"]; ?>">
                <?php echo $alumno["nombre"]." ".$alumno["apellidos"]; ?>
            </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Oferta</label>
        <select name="id_ofertas" class="form-control" require>
            <option value="">Seleccione una oferta</option>
            <?php while($oferta= mysqli_fetch_assoc($resultadoOfertas)){ ?>
            <option value="<?php echo $oferta["id"]; ?>">
                <?php echo $oferta["oferta"]; ?>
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