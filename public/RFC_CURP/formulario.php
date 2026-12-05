
<?php
session_start();

$errores = $_SESSION["errores"] ?? [];

$curp = $_SESSION["curp"] ?? "";
$rfc = $_SESSION["rfc"] ?? "";

unset($_SESSION["errores"]);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro CURP y RFC</title>
</head>
<body>

    <h2>Registro de CURP y RFC</h2>

    <form action="procesar.php" method="POST">

        <label>CURP:</label>
        <input type="text" name="curp"
               value="<?php echo htmlspecialchars($curp); ?>">

        <br><br>

        <label>RFC:</label>
        <input type="text" name="rfc"
               value="<?php echo htmlspecialchars($rfc); ?>">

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
