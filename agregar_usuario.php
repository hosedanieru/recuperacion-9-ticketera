<?php
include 'config.php';
if ($_POST) {
    $conexion->query("INSERT INTO usuarios(nombre,email) VALUES ('{$_POST['nombre']}','{$_POST['email']}')");
    header("Location: index.php");
}
?>
<form method="post">
    Nombre: <input type="text" name="nombre" required><br>
    Email: <input type="email" name="email"><br>
    <button type="submit">Guardar</button>
</form>
