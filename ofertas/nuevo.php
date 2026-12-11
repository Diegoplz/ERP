<?php
$ruta="../";
include("../includes/sesion.php");
include("../includes/db.php");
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
    $sqlEmpresas= "SELECT * FROM empresas ORDER BY nombre_comercial ASC";
    $resultadoEmpresas= mysqli_query($conexion, $sqlEmpresas);
    ?>    
        <form action="insertar.php" method="POST">
            <div class="mb-3">
                <?php if($_SESSION["id_role"] == 1){ ?>
                    <div class="mb-3">
                        <label>Empresa</label>
                        <select name="id_empresas" class="form-control" required>
                            <option value="">Selecciona una empresa</option>
                            <?php while($empresa = mysqli_fetch_assoc($resultadoEmpresas)){ ?>
                                <option value="<?php echo $empresa["id"]; ?>">
                                    <?php echo $empresa["nombre_comercial"]; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                <?php } ?>

            <div class="mb-3">
                <label>Oferta</label>
                <input type="text" name="oferta" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control" rows="2"></textarea>
            </div>

            <div class="mb-3">
                <label>Fecha Inicio</label>
                <input type="date" name="fechaIni" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Fecha Fin</label>
                <input type="date" name="fechasFin" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Estado</label>
                <select name="estado" class="form-control" required>
                    <option value="1">Activa</option>
                    <option value="0">Cerrada</option>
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