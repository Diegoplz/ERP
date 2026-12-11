<?php
$ruta = "../";
include("../includes/sesion.php");
include("../includes/db.php");

if($_SESSION["id_role"] == 1){

    // ADMINISTRADOR
    $sql = "SELECT ref_ofertas_alumnos.id,
                alumnos.id AS id_alumnos,
                alumnos.nombre,
                alumnos.apellidos,
                alumnos.cv,
                empresas.nombre_comercial,
                ofertas.oferta,
                ofertas.estado
            FROM ref_ofertas_alumnos
            INNER JOIN alumnos
                ON ref_ofertas_alumnos.id_alumnos = alumnos.id
            INNER JOIN ofertas
                ON ref_ofertas_alumnos.id_ofertas = ofertas.id
            INNER JOIN empresas
                ON ofertas.id_empresas = empresas.id
            ORDER BY ref_ofertas_alumnos.id DESC";

}elseif($_SESSION["id_role"] == 2){
    // EMPRESA
    $idUsuario = $_SESSION["id"];
    $sql = "SELECT ref_ofertas_alumnos.id,
                alumnos.id AS id_alumnos,
                alumnos.nombre,
                alumnos.apellidos,
                alumnos.cv,
                empresas.nombre_comercial,
                ofertas.oferta,
                ofertas.estado
            FROM ref_ofertas_alumnos
            INNER JOIN alumnos
                ON ref_ofertas_alumnos.id_alumnos = alumnos.id
            INNER JOIN ofertas
                ON ref_ofertas_alumnos.id_ofertas = ofertas.id
            INNER JOIN empresas
                ON ofertas.id_empresas = empresas.id
            WHERE empresas.id_usuarios = '$idUsuario'
            ORDER BY ref_ofertas_alumnos.id DESC";

}else{
    // ALUMNO
    $idUsuario = $_SESSION["id"];
    $sql = "SELECT ref_ofertas_alumnos.id,
                alumnos.id AS id_alumnos,
                alumnos.nombre,
                alumnos.apellidos,
                alumnos.cv,
                empresas.nombre_comercial,
                ofertas.oferta,
                ofertas.estado
            FROM ref_ofertas_alumnos
            INNER JOIN alumnos
                ON ref_ofertas_alumnos.id_alumnos = alumnos.id
            INNER JOIN ofertas
                ON ref_ofertas_alumnos.id_ofertas = ofertas.id
            INNER JOIN empresas
                ON ofertas.id_empresas = empresas.id
            WHERE alumnos.id_usuarios = '$idUsuario'
            ORDER BY ref_ofertas_alumnos.id DESC";
}

$resultado = $conexion->query($sql);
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
                    <h3 class="mb-0">Inscripciones</h3>
                </div>
                <div class="col-sm-6 text-end">
                    <?php if($_SESSION["id_role"] == 1){ ?>
                    <a href="nuevo.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i>
                        Nueva inscripción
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
                        Inscripciones de alumnos a ofertas
                    </h3>
                </div>
                <div class="card-body">
                    <!--Aqui ira la tabla--->
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Alumno</th>
                                <th>Empresa</th>
                                <th>Oferta</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($fila=$resultado->fetch_assoc()){ ?>
                            <tr>
                                <td><?php echo $fila["id"]; ?></td>
                                <td><?php echo $fila["nombre"]." ".$fila["apellidos"]; ?></td>
                                <td><?php echo $fila["nombre_comercial"]; ?></td>
                                <td><?php echo $fila["oferta"]; ?></td>
                                <td>
                                    <!---Administrador-->
                                    <?php if($_SESSION["id_role"] == 1){ ?>
                                    <a href="editar.php?id=<?php echo $fila["id"]; ?>" class="btn btn-warning btn-sm" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="#" class="btn btn-danger btn-sm" onclick="eliminar(<?php echo $fila['id']; ?>)">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    <?php } ?>
                                    <!--Empresa-->
                                    <?php if($_SESSION["id_role"] == 2){ ?>
                                    <?php if(!empty($fila["cv"])){ ?>
                                        <a href="../uploads/cv/<?php echo $fila["cv"]; ?>"
                                        target="_blank"
                                        class="btn btn-info btn-sm"
                                        title="Ver CV">
                                            <i class="bi bi-file-earmark-pdf"></i> Ver CV
                                        </a>
                                    <?php }else{ ?>
                                        <span class="badge bg-secondary">Sin CV</span>
                                    <?php } ?>
                                <?php } ?>
                                <!---Alumno-->
                                <?php if($_SESSION["id_role"] == 3){ ?>
                                        <?php
                                            if($fila["estado"] == 1){
                                                echo '<span class="badge bg-success">Activa</span>';
                                            }else{
                                                echo '<span class="badge bg-danger">Cerrada</span>';
                                            }
                                        ?>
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
        title:'¿Eliminar inscripcion?',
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
                title:"Inscripcion creada",
                text: "La inscripcion se ha creado correctamente."
            });
        }

        if(mensaje=="actualizado"){
            Swal.fire({
                icon:"success",
                title:"Inscripcion actualizada",
                text: "La inscripcion se ha actualizado correctamente."
            });
        }

        if(mensaje=="eliminado"){
            Swal.fire({
                icon:"success",
                title:"Inscripcion eliminada",
                text: "La inscripcion se ha eliminado correctamente."
            });
        }

    </script>

    <?php } ?>
</body>
</html>