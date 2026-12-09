<?php

function soloAdministrador()
{
    if (!isset($_SESSION["id_role"]) || $_SESSION["id_role"] != 1) {
        header("Location: ../index.php");
        exit;
    }
}

function administradorOEmpresa()
{
    if (!isset($_SESSION["id_role"]) || !in_array($_SESSION["id_role"], [1, 2])) {
        header("Location: ../index.php");
        exit;
    }
}

function cualquierUsuario()
{
    if (!isset($_SESSION["id_role"])) {
        header("Location: ../login.php");
        exit;
    }
}
?>