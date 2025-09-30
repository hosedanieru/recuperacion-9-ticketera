<?php
include 'config.php';
include 'functions.php';
$tickets = obtenerTickets($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticketera de Soporte</title>
</head>
<body>
    <h1>Gestión de Tickets</h1>
    <a href="agregar_ticket.php">➕ Nuevo Ticket</a> |
    <a href="agregar_usuario.php">👤 Nuevo Usuario</a> |
    <a href="exportar_pdf.php">📄 Exportar PDF (Cerrados)</a> |
    <a href="grafico.php">📊 Gráfico de Resolución</a>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th><th>Título</th><th>Usuario</th><th>Prioridad</th>
            <th>Estado</th><th>Fecha Creación</th><th>Acciones</th>
        </tr>
        <?php while($row = $tickets->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['titulo'] ?></td>
            <td><?= $row['usuario'] ?></td>
            <td><?= $row['prioridad'] ?></td>
            <td><?= $row['estado'] ?></td>
            <td><?= $row['fecha_creacion'] ?></td>
            <td>
                <?php if($row['estado'] != 'Cerrado'){ ?>
                    <a href="cerrar_ticket.php?id=<?= $row['id'] ?>">✅ Cerrar</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
