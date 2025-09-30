<?php
include 'config.php';
if (isset($_GET['id'])) {
    $conexion->query("UPDATE tickets SET estado='Cerrado', fecha_cierre=NOW() WHERE id={$_GET['id']}");
}
header("Location: index.php");
?>
