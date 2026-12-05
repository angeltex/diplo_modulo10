
<?php

session_start();

$errores = [];

$curp = strtoupper(trim($_POST["curp"] ?? ""));
$rfc = strtoupper(trim($_POST["rfc"] ?? ""));

if ($curp == "") {

    $errores[] = "La CURP es obligatoria.";

} else {

    $expresionCURP = '/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM](AS|BC|BS|CC|CS|CH|CL|
CM|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|
NE)[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/i';

    if (!preg_match($expresionCURP, $curp)) {

        $errores[] = "La CURP no tiene un formato válido.";

    }
}


if ($rfc == "") {

    $errores[] = "El RFC es obligatorio.";

} else {

    $expresionRFC = '/^[A-ZÑ&]{3,4}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])([A-Z\d]{2}[A\d])?$/i';

    if (!preg_match($expresionRFC, $rfc)) {

        $errores[] = "El RFC no tiene un formato válido.";

    }
}


if (!empty($errores)) {

    $_SESSION["errores"] = $errores;

    $_SESSION["curp"] = $curp;
    $_SESSION["rfc"] = $rfc;

    header("Location: formulario.php");
    exit;
}


$_SESSION["curp"] = $curp;
$_SESSION["rfc"] = $rfc;

header("Location: resultado.php");
exit;

?>
