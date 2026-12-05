
<?php
session_start();

$errores = $_SESSION["errores"] ?? [];

$nombre = $_SESSION["nombre"] ?? "";
$email = $_SESSION["email"] ?? "";
$edad = $_SESSION["edad"] ?? "";

unset($_SESSION["errores"]);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de registro</title>
</head>
<body>

    <h2>Registro de usuario</h2>

    <form action="procesar.php" method="POST">

        <label>Nombre:</label>
        <input type="text" name="nombre"
               value="<?php echo htmlspecialchars($nombre); ?>">

        <br><br>

        <label>Email:</label>
        <input type="text" name="email"
               value="<?php echo htmlspecialchars($email); ?>">

        <br><br>

        <label>Edad:</label>
        <input type="text" name="edad"
               value="<?php echo htmlspecialchars($edad); ?>">

        <br><br>

        <button type="submit">Registrar</button>

    </form>

    <?php if (!empty($errores)): ?>

        <h3>Errores encontrados:</h3>

        <?php foreach ($errores as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>
