<?php
$correos = require 'correos.php';

function limpiarCorreo($correo)
{
    $correo = trim($correo);
    $correoLimpio = filter_var($correo, FILTER_SANITIZE_EMAIL);
    return $correoLimpio;
}

function validarCorreo($correo)
{
    return filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;
}
$resultados = [];

foreach ($correos as $correo) {

    $limpio = limpiarCorreo($correo);
    $validoOriginal = validarCorreo(trim($correo));
    $validoLimpio = validarCorreo($limpio);

    if ($validoOriginal) {
        $estatus = "OK";
    } elseif ($validoLimpio) {
        $estatus = "REVISAR";
    } else {
        $estatus = "INVÁLIDO";
    }
    $resultados[] = [
        'original' => $correo,
        'limpio' => $limpio,
        'valido' => $validoLimpio,
        'estatus' => $estatus
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validador de correos</title>

</head>

<body>

    <h1>Validador de correos electrónicos</h1>

    <table border="1" cellpanddng="10" cellspacing="0">
        <thead>
            <tr>
                <th>Correo original</th>
                <th>Limpio</th>
                <th>Válido</th>
                <th>Estatus</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($resultados as $resultado): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($resultado['original']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($resultado['limpio']) ?>
                    </td>

                    <td>
                            <?= $resultado['valido'] ? htmlspecialchars($resultado['limpio']) 
        : '' ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($resultado['estatus']) ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>
    </table>

</body>
</html>