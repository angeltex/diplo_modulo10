<?php

session_start();

$correo = trim($_POST['correo'] ?? '');
$clave = trim($_POST['clave'] ?? '');

$errores = [];


if ($correo === '') {
    $errores[] = "El correo electrónico es obligatorio.";
} elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El correo electrónico no tiene un formato válido.";
}

if ($clave === '') {
    $errores[] = "La clave numérica es obligatoria.";
} elseif (!ctype_digit($clave) || (int)$clave <= 0) {
    $errores[] = "La clave debe ser un número entero positivo.";
} elseif (strlen($clave) > 6) {
    $errores[] = "La clave no puede tener más de 6 cifras.";
}

if (!empty($errores)) {

    $_SESSION['errores'] = $errores;
    $_SESSION['correo'] = $correo;
    $_SESSION['clave'] = $clave;

    header('Location: index.php');
    exit;
}

$claveFormateada = str_pad($clave, 6, '0', STR_PAD_LEFT);


$_SESSION['correo'] = $correo;
$_SESSION['claveFormateada'] = $claveFormateada;

header('Location: resultado.php');
exit;