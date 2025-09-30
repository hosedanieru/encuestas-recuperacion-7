<?php
include "config.php";
$data = [];
$sql = "SELECT p.texto, COUNT(*) as total, AVG(r.respuesta) as promedio
        FROM respuestas r
        JOIN preguntas p ON r.pregunta_id=p.id
        GROUP BY p.id";
$res = $conn->query($sql);
while($row=$res->fetch_assoc()){ $data[]=$row; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gráficos encuesta</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2>📊 Resultados de encuestas</h2>
    <canvas id="barChart"></canvas>
    <canvas id="pieChart"></canvas>

    <script>
        const preguntas = <?= json_encode(array_column($data,'texto')) ?>;
        const promedios = <?= json_encode(array_map('floatval',array_column($data,'promedio'))) ?>;

        // Gráfico de barras
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: preguntas,
                datasets: [{
                    label: 'Promedio respuestas',
                    data: promedios
                }]
            }
        });

        // Gráfico de pastel
        new Chart(document.getElementById('pieChart'), {
            type: 'pie',
            data: {
                labels: preguntas,
                datasets: [{
                    label: 'Distribución',
                    data: promedios
                }]
            }
        });
    </script>
</body>
</html>
