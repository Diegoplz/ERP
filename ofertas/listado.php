<?php
$ruta = "../";
include("../includes/sesion.php");
include("../includes/db.php");

if($_SESSION["id_role"] == 1){
    // Administrador
    $sql = "SELECT ofertas.*, empresas.nombre_comercial
            FROM ofertas INNER JOIN empresas ON ofertas.id_empresas = empresas.id
            ORDER BY ofertas.id ASC";
}elseif($_SESSION["id_role"] == 2){
    // Empresa
    $idUsuario = $_SESSION["id"];
    $sql = "SELECT ofertas.*, empresas.nombre_comercial
            FROM ofertas INNER JOIN empresas ON ofertas.id_empresas = empresas.id
            WHERE empresas.id_usuarios = '$idUsuario'
            ORDER BY ofertas.id ASC";
}else{
    // Alumno
    $sql = "SELECT ofertas.*, empresas.nombre_comercial
            FROM ofertas
            INNER JOIN empresas ON ofertas.id_empresas = empresas.id
            WHERE ofertas.estado = 1
            ORDER BY ofertas.id ASC";
}

$resultado = mysqli_query($conexion, $sql);
?>

<!doctype html>
<html lang="es">
<?php include("../includes/head.php"); ?>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <?php include("../includes/header.php"); ?>
    <?php include("../includes/sidebar.php"); ?>
    <main class="app-main">
    <!--Aqui va el listado---> 
    <!---Cabecera-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class=col-sm-6>
                    <h3 class="mb-0">Ofertas</h3>
                </div>
                <div class="col-sm-6 text-end">
                    <?php if($_SESSION["id_role"] != 3){ ?>
                    <a href="nuevo.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i>
                        Nueva oferta
                    </a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <!---Contenido---->
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Listado de ofertas
                    </h3>
                </div>
                <div class="card-body">
                    <!--Aqui ira la tabla--->
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Empresa</th>
                                <th>Oferta</th>
                                <th>Descripción</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                    <?php while($fila = $resultado->fetch_assoc()){ ?>
                    <tr>
                        <td><?php echo $fila["id"]; ?></td>
                        <td><?php echo $fila["nombre_comercial"]; ?></td>
                        <td><?php echo $fila["oferta"]; ?></td>
                        <td><?php echo $fila["descripcion"]; ?></td>
                        <td><?php echo $fila["fechaIni"]; ?></td>
                        <td><?php echo $fila["fechasFin"]; ?></td>
                        <td>
                            <?php
                            if($fila["estado"] == 1){
                                echo '<span class="badge bg-success">Activa</span>';
                            }else{
                                echo '<span class="badge bg-danger">Cerrada</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <?php  if(in_array($_SESSION["id_role"], [1,2])){ ?>
                                <a href="editar.php?id=<?php echo $fila["id"]; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <?php } ?>
                                <?php if($_SESSION["id_role"] == 1){ ?>
                                <a href="#" class="btn btn-danger btn-sm" onclick="eliminar(<?php echo $fila["id"]; ?>)">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php } ?>
                                <?php if($_SESSION["id_role"] == 3 && $fila["estado"] == 1){ ?>
                                <a href="../ref_ofertas_alumnos/inscribirse.php?id=<?php echo $fila["id"]; ?>"
                                class="btn btn-success btn-sm">
                                    <i class="bi bi-check-circle"></i> Inscribirse
                                </a>
                                <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </main> 
    <?php include("../includes/footer.php"); ?> 
</div>
    <?php include("../includes/scripts.php"); ?>
    <script>
function eliminar(id){
    Swal.fire({ //ESto crea la ventana
        title:'¿Eliminar oferta?',
        text: "Una vez eliminada, no se podra recuperar!",
        icon: 'warning',

        showCancelButton: true,

        confirmCancelcolor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result)=>{//Esto espera que el usuario presione el boton.
        if(result.isConfirmed){//si presiona si entra aqui.
            window.location = "borrar.php?id=" + id;
        }
    })
}
    </script>
    <?php if(isset($_GET["mensaje"])) {?>

    <script>
        let mensaje = "<?php echo $_GET["mensaje"]; ?>"

        if(mensaje=="insertado"){
            Swal.fire({
                icon:"success",
                title:"Oferta creada",
                text: "La oferta se ha creado correctamente."
            });
        }

        if(mensaje=="actualizado"){
            Swal.fire({
                icon:"success",
                title:"Oferta actualizada",
                text: "La oferta se ha actualizado correctamente."
            });
        }

        if(mensaje=="eliminado"){
            Swal.fire({
                icon:"success",
                title:"Oferta eliminada",
                text: "La oferta se ha eliminado correctamente."
            });
        }

        if(mensaje=="inscrito"){
        Swal.fire({
            icon:"success",
            title:"Inscripción realizada",
            text:"Te has inscrito correctamente en la oferta."
        });
        }
        if(mensaje=="ya_inscrito"){
            Swal.fire({
                icon:"warning",
                title:"Ya estás inscrito",
                text:"Ya habías realizado la inscripción en esta oferta."
            });
        }
    </script>

    <?php } ?>
</body>
</html>