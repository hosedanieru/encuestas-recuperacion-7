<?php
include "config.php";
include "functions.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $encuestado = $_POST['encuestado'];
    foreach ($_POST['respuesta'] as $pregunta_id => $resp) {
        guardarRespuesta($conn, $pregunta_id, $encuestado, $resp);
    }
    echo "✅ Respuestas guardadas<br><a href='index.php'>Volver</a>";
}
?>
<!DOCTYPE html>
<html>
<head><title>Responder encuesta</title></head>
<body>
    <h2>Responder encuesta</h2>
    <form method="POST">
        <label>Encuestado:</label>
        <select name="encuestado">
            <?php $encuestados=getEncuestados($conn); while($e=$encuestados->fetch_assoc()): ?>
                <option value="<?= $e['id'] ?>"><?= $e['nombre'] ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <?php $preguntas=getPreguntas($conn); while($p=$preguntas->fetch_assoc()): ?>
            <label><?= $p['texto'] ?></label><br>
            <select name="respuesta[<?= $p['id'] ?>]">
                <option value="1">Malo</option>
                <option value="2">Regular</option>
                <option value="3">Bueno</option>
                <option value="4">Excelente</option>
            </select><br><br>
        <?php endwhile; ?>

        <button type="submit">Enviar respuestas</button>
    </form>
</body>
</html>
