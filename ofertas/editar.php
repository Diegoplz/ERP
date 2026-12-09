<?php 
$ruta="../";

include("../includes/sesion.php");
include("../includes/permisos.php");

administradorOEmpresa();
include("../includes/db.php");


$id=$_GET["id"];
$sql="SELECT * FROM ofertas WHERE id=".$id;
$resultado= mysqli_query($conexion, $sql);
$fila= mysqli_fetch_assoc($resultado);// fila contendra todos los datos de la empresa
$sqlEmpresa="SELECT * FROM empresas ORDER BY nombre_comercial ASC";
$resultadoEmpresas= mysqli_query($conexion, $sqlEmpresa);
?>

<!doctype html>
<html lang="es">

<?php include("../includes/head.php"); ?>


<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper"> 
    <?php include("../includes/header.php"); ?> 
    <?php include("../includes/sidebar.php"); ?>
    

    

    <main class="app-main">      
        <form action="actualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $fila["id"]; ?>">
            <div class="mb-3">
                <label>Empresa</label>
                <select name="id_empresas" class="form-control" required>
                    <?php while($empresa = mysqli_fetch_assoc($resultadoEmpresas)){ ?>
                        <option value="<?php echo $empresa["id"]; ?>"
                            <?php if($empresa["id"] == $fila["id_empresas"]){ echo "selected";} ?>>
                            <?php echo $empresa["nombre_comercial"]; ?>
                        </option>
                        <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Oferta</label>
                <input type="text" name="oferta" class="form-control" value="<?php echo $fila["oferta"]; ?>" required>
            </div>
            <div class="mb-3">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control" rows="2"><?php echo $fila["descripcion"]; ?></textarea>
            </div>

            <div class="mb-3">
                <label>Fecha Inicio</label>
                <input type="date" name="fechaIni" class="form-control" value="<?php echo $fila["fechaIni"]; ?>" required>
            </div>

            <div class="mb-3">
                <label>Fecha Fin</label>
                <input type="date" name="fechasFin" class="form-control" value="<?php echo $fila["fechasFin"]; ?>" required>
            </div>

            <div class="mb-3">
                <label>Estado</label>
                <select name="estado" class="form-control">
                    <option value="1" <?php if($fila["estado"]==1)echo "selected";?>>Activa</option>
                    <option value="0" <?php if($fila["estado"]==0)echo "selected";?>>Cerrada</option>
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
