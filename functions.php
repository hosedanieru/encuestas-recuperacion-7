<?php
function getPreguntas($conn) {
    return $conn->query("SELECT * FROM preguntas");
}

function getEncuestados($conn) {
    return $conn->query("SELECT * FROM encuestados");
}

function guardarRespuesta($conn, $pregunta_id, $encuestado_id, $respuesta) {
    $sql = "INSERT INTO respuestas (pregunta_id, encuestado_id, respuesta)
            VALUES ($pregunta_id, $encuestado_id, $respuesta)";
    return $conn->query($sql);
}
?>
