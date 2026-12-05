
<?php

session_start();
if (
    empty($_SESSION["curp"]) ||
    empty($_SESSION["rfc"])
) {
    header("Location: formulario.php");
    exit;
}

$curp = $_SESSION["curp"];
$rfc = $_SESSION["rfc"];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del registro</title>
</head>
<body>

    <h2>¡Registro exitoso!</h2>

    <p>
        CURP:
        <?php echo htmlspecialchars($curp); ?>
    </p>

    <p>
        RFC:
        <?php echo htmlspecialchars($rfc); ?>
    </p>

    <a href="formulario.php">Regresar al formulario</a>

</body>
</html>
