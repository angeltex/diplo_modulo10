
<?php

session_start();

if (
    empty($_SESSION["nombre"]) ||
    empty($_SESSION["email"]) ||
    empty($_SESSION["edad"])
) {
    header("Location: formulario.php");
    exit;
}
$nombre=$_SESSION["nombre"];
$email= $_SESSION["email"];
$edad= $_SESSION["edad"]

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
        Nombre:
        <?php echo htmlspecialchars($nombre); ?>
    </p>

    <p>
        Email:
        <?php echo htmlspecialchars($email); ?>
    </p>

    <p>
        Edad:
        <?php echo htmlspecialchars($edad); ?>
    </p>

    <a href="formulario.php">Regresar al formulario</a>

</body>
</html>
