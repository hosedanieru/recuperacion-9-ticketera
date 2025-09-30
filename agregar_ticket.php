<?php
include 'config.php';
$usuarios = $conexion->query("SELECT * FROM usuarios");

if ($_POST) {
    $conexion->query("INSERT INTO tickets(usuario_id,titulo,descripcion,prioridad,estado) 
    VALUES ('{$_POST['usuario_id']}','{$_POST['titulo']}','{$_POST['descripcion']}','{$_POST['prioridad']}','Abierto')");
    header("Location: index.php");
}
?>
<form method="post">
    Usuario:
    <select name="usuario_id">
        <?php while($u = $usuarios->fetch_assoc()) { echo "<option value='{$u['id']}'>{$u['nombre']}</option>"; } ?>
    </select><br>
    Título: <input type="text" name="titulo" required><br>
    Descripción: <textarea name="descripcion"></textarea><br>
    Prioridad: 
    <select name="prioridad">
        <option>Alta</option>
        <option>Media</option>
        <option>Baja</option>
    </select><br>
    <button type="submit">Guardar</button>
</form>
