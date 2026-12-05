<?php

session_start();

$comentario = $_POST['comentario'] ?? '';

$errores = [];

function validarEtiquetas($comentario)
{
    // Eliminar las etiquetas permitidas
    $comentarioLimpio = preg_replace(
        '/<\/?(b|i|p|br|ul|ol|li)>/i','',$comentario
    );

    if (preg_match('/<[^>]*>/', $comentarioLimpio)) {
        return false;
    }

    return true;
}


if (trim(strip_tags($comentario)) === '') {
    $errores[] = "El comentario no puede estar vacío.";
}

if (!validarEtiquetas($comentario)) {
    $errores[] = "El comentario contiene etiquetas HTML no permitidas o mal formadas.";
}


if (!empty($errores)) {

    $_SESSION['errores'] = $errores;
    $_SESSION['comentario'] = $comentario;

    header('Location: index.php');
    exit;
}


$_SESSION['comentario'] = $comentario;

header('Location: resultado.php');
exit;