<?php

session_start();

$errores = $_SESSION['errores'] ?? [];
$correo = $_SESSION['correo'] ?? '';
$clave = $_SESSION['clave'] ?? '';

unset($_SESSION['errores']);
unset($_SESSION['correo']);
unset($_SESSION['clave']);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro de correo y clave</title>

    <style>
          .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="contenedor">

        <h1>Registro</h1>

        <?php foreach ($errores as $error): ?>
            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endforeach; ?>

        <form action="procesar.php" method="POST">

            <label for="correo">Correo electrónico:</label>

            <input
                type="text"
                name="correo"
                id="correo"
                placeholder="ejemplo@correo.com"
                value="<?= htmlspecialchars($correo) ?>"
            >

            <label for="clave">Clave numérica:</label>

            <input
                type="text"
                name="clave"
                id="clave"
                placeholder="Ingresa un número entero positivo"
                value="<?= htmlspecialchars($clave) ?>"
            >

            <button type="submit">Enviar</button>

        </form>

    </div>

</body>
</html>