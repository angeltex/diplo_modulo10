
<?php
session_start();

// Recibir los datos
$password = $_POST["password"] ?? "";
$confirmar = $_POST["confirmar"] ?? "";

$errores = [];

if (!preg_match('/[a-z]/', $password)) {
    $errores[] = "La contraseña debe contener al menos una letra minúscula.";
}

if (!preg_match('/[A-Z]/', $password)) {
    $errores[] = "La contraseña debe contener al menos una letra mayúscula.";
}

if (!preg_match('/[0-9]/', $password)) {
    $errores[] = "La contraseña debe contener al menos un número.";
}

if (!preg_match('/[^a-zA-Z0-9\s]/', $password)) {
    $errores[] = "La contraseña debe contener al menos un carácter especial.";
}

if (preg_match('/\s/', $password)) {
    $errores[] = "La contraseña no debe contener espacios en blanco ni saltos de línea.";
}

$longitud = strlen($password);

if ($longitud < 8 || $longitud > 24) {
    $errores[] = "La contraseña debe tener una longitud mínima de 8 y máxima de 24 caracteres.";
}

if ($password !== $confirmar) {
    $errores[] = "Las contraseñas deben ser iguales.";
}

if (!empty($errores)) {

    $_SESSION["errores"] = $errores;

    $_SESSION["password"] = $password;
    $_SESSION["confirmar"] = $confirmar;

    header("Location: formulario.php");
    exit();

} else {

    header("Location: resultado.php");
    exit();

}

?>
