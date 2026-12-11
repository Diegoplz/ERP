<?php
$ruta="";
include("includes/sesion.php");
include("includes/db.php");

$sql="SELECT COUNT(*) as total FROM usuarios";
$usuarios= mysqli_fetch_assoc(mysqli_query($conexion, $sql));

$sql="SELECT COUNT(*) as total FROM empresas";
$empresas= mysqli_fetch_assoc(mysqli_query($conexion, $sql));

$sql= "SELECT COUNT(*) as total FROM alumnos";
$alumnos= mysqli_fetch_assoc(mysqli_query($conexion, $sql));

$sql= "SELECT COUNT(*) as total FROM ofertas";
$ofertas= mysqli_fetch_assoc(mysqli_query($conexion, $sql));

$sql= "SELECT COUNT(*) as total FROM ref_ofertas_alumnos";
$inscripciones=mysqli_fetch_assoc(mysqli_query($conexion, $sql));

if($_SESSION["id_role"] == 1){

    // ======================
    // ADMINISTRADOR
    // ======================

    $sql="SELECT COUNT(*) as total FROM usuarios";
    $usuarios= mysqli_fetch_assoc(mysqli_query($conexion, $sql));

    $sql="SELECT COUNT(*) as total FROM empresas";
    $empresas= mysqli_fetch_assoc(mysqli_query($conexion, $sql));

    $sql="SELECT COUNT(*) as total FROM alumnos";
    $alumnos= mysqli_fetch_assoc(mysqli_query($conexion, $sql));

    $sql="SELECT COUNT(*) as total FROM ofertas";
    $ofertas= mysqli_fetch_assoc(mysqli_query($conexion, $sql));

    $sql="SELECT COUNT(*) as total FROM ref_ofertas_alumnos";
    $inscripciones=mysqli_fetch_assoc(mysqli_query($conexion, $sql));

}elseif($_SESSION["id_role"] == 2){

    // ======================
    // EMPRESA
    // ======================

    $idUsuario = $_SESSION["id"];

    $sql = "SELECT COUNT(*) as total
            FROM empresas
            WHERE id_usuarios='$idUsuario'";
    $empresa = mysqli_fetch_assoc(mysqli_query($conexion,$sql));

    $sql = "SELECT COUNT(*) as total
            FROM ofertas
            INNER JOIN empresas
                ON ofertas.id_empresas = empresas.id
            WHERE empresas.id_usuarios='$idUsuario'";
    $ofertas = mysqli_fetch_assoc(mysqli_query($conexion,$sql));

    $sql = "SELECT COUNT(*) as total
            FROM ref_ofertas_alumnos
            INNER JOIN ofertas
                ON ref_ofertas_alumnos.id_ofertas = ofertas.id
            INNER JOIN empresas
                ON ofertas.id_empresas = empresas.id
            WHERE empresas.id_usuarios='$idUsuario'";
    $inscripciones = mysqli_fetch_assoc(mysqli_query($conexion,$sql));

}else{

    // ======================
    // ALUMNO
    // ======================

    $idUsuario = $_SESSION["id"];

    $sql="SELECT COUNT(*) as total FROM ofertas";
    $ofertas= mysqli_fetch_assoc(mysqli_query($conexion, $sql));

    $sql = "SELECT COUNT(*) as total
            FROM ref_ofertas_alumnos
            INNER JOIN alumnos
                ON ref_ofertas_alumnos.id_alumnos = alumnos.id
            WHERE alumnos.id_usuarios='$idUsuario'";
    $inscripciones = mysqli_fetch_assoc(mysqli_query($conexion,$sql));

}
?>

<!doctype html>
<html lang="es">

<?php include("includes/head.php"); ?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper"> 
    <?php include("includes/header.php"); ?> 
    <?php include("includes/sidebar.php"); ?>

    <main class="app-main">
      <div class="container-fluid">
            <h1 class="mb-4">Dashboard</h1>
            <div class="row">
              <?php if($_SESSION["id_role"] == 1){ ?>
                <div class="col-lg-3 col-6">
                  <div class="small-box text-bg-primary">
                    <div class="inner">
                      <h3><?php echo $usuarios["total"]; ?></h3>
                      <p>Usuarios</p>
                    </div>
                    <div class="small-box-icon">
                      <i class="bi bi-people-fill"></i>
                    </div>
                    <a href="usuarios/listado.php" class="small-box-footer">
                    Ver usuarios <i class="bi bi-arrow-right-circle"></i>
                    </a>
                  </div>
                </div>
                <?php } ?>

                <?php if(in_array($_SESSION["id_role"], [1,2])) {?>
                <div class="col-lg-3 col-6">
                  <div class="small-box text-bg-success">
                    <div class="inner">
                      <h3><?php echo $empresas["total"]; ?></h3>
                      <p>Empresas</p>
                    </div>
                    <div class="small-box-icon">
                      <i class="bi bi-building"></i>
                    </div>
                    <a href="empresas/listado.php" class="small-box-footer">
                    Ver empresas <i class="bi bi-arrow-right-circle"></i>
                    </a>
                  </div>
                </div>
                <?php } ?>

                <?php if(in_array($_SESSION["id_role"], [1,3])) {?>
                <div class="col-lg-3 col-6">
                  <div class="small-box text-bg-warning">
                    <div class="inner">
                      <h3><?php echo $alumnos["total"]; ?></h3>
                      <p>Alumnos</p>
                    </div>
                    <div class="small-box-icon">
                      <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <a href="alumnos/listado.php" class="small-box-footer">
                    Ver alumnos <i class="bi bi-arrow-right-circle"></i>
                    </a>
                  </div>
                </div>
                <?php } ?>

                <div class="col-lg-3 col-6">
                  <div class="small-box text-bg-danger">
                    <div class="inner">
                      <h3><?php echo $ofertas["total"]; ?></h3>
                      <p>Ofertas</p>
                    </div>
                    <div class="small-box-icon">
                      <i class="bi bi-briefcase-fill"></i>
                    </div>
                    <a href="ofertas/listado.php" class="small-box-footer">
                    Ver ofertas <i class="bi bi-arrow-right-circle"></i>
                    </a>
                  </div>
                </div>
            </div>

                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-info">
                            <div class="inner">
                              <h3><?php echo $inscripciones["total"]; ?></h3>
                              <p>Inscripciones</p>
                            </div>
                            <div class="small-box-icon">
                              <i class="bi bi-person-check-fill"></i>
                            </div>
                            <a href="ref_ofertas_alumnos/listado.php" class="small-box-footer">
                              Ver inscripciones <i class="bi bi-arrow-right-circle"></i>
                              </a>
                            </div>
                        </div>
                    </div>
                </div>

</main> 
    </main>  
    
    <?php include("includes/footer.php"); ?>  
  </div>
    <?php include("includes/scripts.php"); ?>
</body>
</html>