<?php

session_start();

$errores = $_SESSION['errores'] ?? [];
$comentario = $_SESSION['comentario'] ?? '';

unset($_SESSION['errores']);
unset($_SESSION['comentario']);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Formulario de comentarios</title>

    <style>
        .error {
    color: red;
    margin-bottom: 10px;
}
    </style>
</head>

<body>

    <div class="contenedor">

        <h1>Formulario de comentarios</h1>

        <form action="procesar.php" method="POST">

            <label for="comentario">
                Escribe tu comentario:
            </label>

            <br><br>

            <textarea
                name="comentario"
                id="comentario"
                placeholder="Escribe aquí tu comentario..."
                style="width: 709px; height: 243px;"
            ><?= htmlspecialchars($comentario) ?></textarea>

            <br><br>
             <p class="ayuda">
            Etiquetas permitidas:
            &lt;b&gt;, &lt;i&gt;, &lt;p&gt;, &lt;br&gt;,
            &lt;ul&gt;, &lt;ol&gt;, &lt;li&gt;
        </p>

         <?php foreach ($errores as $error): ?>

            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endforeach; ?>
            <button type="submit">
                Enviar comentario
            </button>

        </form>

    </div>

</body>

</html>