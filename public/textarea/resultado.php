<?php

session_start();

// Verificar que exista un comentario procesado
if (!isset($_SESSION['comentario'])) {
    header('Location: index.php');
    exit;
}

$comentario = $_SESSION['comentario'];

unset($_SESSION['comentario']);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Resultado del comentario</title>
</head>

<body>

    <div class="contenedor">

        <h1>Comentario registrado</h1>

        <div class="comentario">
            <?= $comentario ?>
        </div>

        <br>

        <a href="index.php">Regresar al formulario</a>

    </div>

</body>

</html>