
<?php

session_start();

$errores = [];

$nombre = trim($_POST["nombre"] ?? "");
$email = trim($_POST["email"] ?? "");
$edad = trim($_POST["edad"] ?? "");

if ($nombre == "") {
    $errores[] = "El nombre es obligatorio.";
}

if ($email == "") {
    $errores[] = "El email es obligatorio.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El email no tiene un formato válido.";
}

if ($edad == "") {
    $errores[] = "La edad es obligatoria.";
} elseif (filter_var($edad, FILTER_VALIDATE_INT) === false) {
    $errores[] = "La edad debe ser un número entero.";
} elseif ($edad <= 18 || $edad >= 99) {
    $errores[] = "La edad debe ser mayor de 18 y menor de 99.";
}

if (!empty($errores)) {

    $_SESSION["errores"] = $errores;

    $_SESSION["nombre"] = $nombre;
    $_SESSION["email"] = $email;
    $_SESSION["edad"] = $edad;

    header("Location: formulario.php");
    exit;
}

$_SESSION["nombre"] = $nombre;
$_SESSION["email"] = $email;
$_SESSION["edad"] = $edad;

header("Location: resultado.php");
exit;

?>
