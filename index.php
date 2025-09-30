<?php
include "config.php";
include "functions.php";
$preguntas = getPreguntas($conn);
$encuestados = getEncuestados($conn);
?>
<!DOCTYPE html>
<html>
<head><title>Encuestas de satisfacción</title></head>
<body>
    <h2>Preguntas registradas</h2>
    <ul>
        <?php while($p=$preguntas->fetch_assoc()): ?>
            <li><?= $p['texto'] ?></li>
        <?php endwhile; ?>
    </ul>

    <h2>Encuestados</h2>
    <ul>
        <?php while($e=$encuestados->fetch_assoc()): ?>
            <li><?= $e['nombre'] ?></li>
        <?php endwhile; ?>
    </ul>

    <a href="responder.php">📝 Responder encuesta</a><br>
    <a href="reporte.php">📄 Ver reporte en PDF</a><br>
    <a href="grafico.php">📊 Ver gráficos</a>
</body>
</html>
