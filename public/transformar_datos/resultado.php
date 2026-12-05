<?php

session_start();

if (!isset($_SESSION['correo'], $_SESSION['claveFormateada'])) {
    header('Location: index.php');
    exit;
}
$correo = $_SESSION['correo'];
$clave = $_SESSION['claveFormateada'];
unset($_SESSION['correo']);
unset($_SESSION['claveFormateada']);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>

<body>
    <div class="contenedor">

        <h1>Datos registrados</h1>

        <p>Correo electrónico:</p>
        <div class="dato">
            <?= htmlspecialchars($correo) ?>
        </div>

        <p>Clave numérica:</p>
        <div class="dato">
            <?= htmlspecialchars($clave) ?>
        </div>

        <a href="index.php">Regresar al formulario</a>

    </div>

</body>
</html>