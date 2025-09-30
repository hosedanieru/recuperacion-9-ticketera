<?php
include 'config.php';

$sql = "SELECT DATEDIFF(fecha_cierre, fecha_creacion) AS dias 
        FROM tickets WHERE estado='Cerrado' AND fecha_cierre IS NOT NULL";
$result = $conexion->query($sql);

$dias = [];
while($row = $result->fetch_assoc()){
    $dias[] = $row['dias'];
}
?>
<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<h2>Tiempos de resolución de tickets (en días)</h2>
<canvas id="grafico"></canvas>
<script>
const ctx = document.getElementById('grafico').getContext('2d');
const grafico = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(range(1, count($dias))) ?>,
        datasets: [{
            label: 'Días de resolución',
            data: <?= json_encode($dias) ?>,
            backgroundColor: '#2196f3'
        }]
    }
});
</script>
</body>
</html>
