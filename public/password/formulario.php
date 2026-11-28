
<?php
session_start();

$errores = $_SESSION["errores"] ?? [];

$password = $_SESSION["password"] ?? "";
$confirmar = $_SESSION["confirmar"] ?? "";

unset($_SESSION["errores"]);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de contraseña</title>
</head>
<body>

    <h2>Registro de contraseña</h2>

    <form action="procesar.php" method="POST">

        <label>Contraseña:</label>
        <input type="password" name="password" value="<?php echo htmlspecialchars($password); ?>">

        <br><br>

        <label>Confirmar contraseña:</label>
        <input type="password" name="confirmar" value="<?php echo htmlspecialchars($confirmar); ?>">

        <br><br>

        <button type="submit">Registrar</button>

    </form>

     <h3>Reglas para crear tu contraseña:</h3>

    <ul>
        <li>Debe contener al menos una letra minúscula.</li>
        <li>Debe contener al menos una letra mayúscula.</li>
        <li>Debe contener al menos un número.</li>
        <li>Debe contener al menos un carácter especial.</li>
        <li>No debe contener espacios en blanco ni saltos de línea.</li>
        <li>Debe tener una longitud mínima de 8 y máxima de 24 caracteres.</li>
        <li>Debes ingresar la misma contraseña en ambos campos.</li>
    </ul>

    <?php if (!empty($errores)): ?>

        <h3>Errores encontrados:</h3>

        <?php foreach ($errores as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>
