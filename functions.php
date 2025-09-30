<?php
function obtenerTickets($conexion) {
    $sql = "SELECT tickets.*, usuarios.nombre AS usuario 
            FROM tickets
            LEFT JOIN usuarios ON tickets.usuario_id = usuarios.id";
    return $conexion->query($sql);
}
?>
