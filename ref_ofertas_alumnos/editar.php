<?php
$ruta="../";
include("../includes/sesion.php");
include("../includes/db.php");

$id=$_GET["id"];

$sql="SELECT * FROM ref_ofertas_alumnos WHERE id=$id";

$resultado= mysqli_query($conexion, $sql);
$fila= mysqli_fetch_assoc($resultado);// fila contendra todos los datos de la empresa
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
        <input type="hidden" name="id" value="<?php echo $fila["id"]; ?>">
    <div class="mb-3">
        <label>Alumno</label>
        <select name="id_alumnos" class="form-control" require>
            <?php while($alumno= mysqli_fetch_assoc($resultadoAlumnos)){ ?>
                <option value="<?php echo $alumno["id"]; ?>"
                    <?php if($alumno["id"]==$fila["id_alumnos"]){echo "selected";} ?>>
                    <?php echo $alumno["nombre"]." ".$alumno["apellidos"]; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Oferta</label>
        <select name="id_ofertas" class="form-control" require>
            <?php while($oferta= mysqli_fetch_assoc($resultadoOfertas)){ ?>
            <option value="<?php echo $oferta["id"]; ?>"
                <?php if($oferta["id"]==$fila["id_ofertas"]){echo "selected";} ?>>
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