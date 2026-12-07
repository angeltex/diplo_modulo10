<?php
$id_usuario = 1;

$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

$pdo = new PDO($dsn, 'postgres', 'Password123.', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$q = $_GET['q'] ?? '';

if (isset($_GET['q'])) {

    try {
         $sql = "SELECT * FROM nota
                WHERE id_usuario = :id_usuario
                AND contenido LIKE :q";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id_usuario' => $id_usuario,
            ':q' => '%' . $q . '%'
        ]);        
    } catch(PDOException $ex) {
        echo 'Error de conexión: ' . $ex->getMessage();
    }
} else {
   $sql = "SELECT * FROM nota
                WHERE id_usuario = :id_usuario";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id_usuario' => $id_usuario
        ]);
}
 $registros = $stmt->fetchAll();


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador</title>
</head>
<body>
    <h1>Notas</h1>

    <form method="get" action="./busqueda-xss.php">
        <input type="text" name="q" size="40" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>">
        <button>Buscar</button>
    </form>
    <br>
    <?php if (isset($q)): ?>
        Buscado:  <?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>
    <?php endif; ?>       
    <br>
    <?php if (isset($registros) && empty($registros)): ?>
        No hay resultados que coincidan con la palabra buscada
    <?php endif; ?>

    <?php if (!empty($registros)): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <td>Usuario</td>
                <td>Contenido</td>
                <td>Fecha de creación</td>
                <td>Fecha de actualización</td>
            </tr>
            <?php foreach($registros as $r): ?>
            <tr>
                <td><?php echo htmlspecialchars((string)$r['id_usuario'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td> <?php echo htmlspecialchars($r['contenido'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$r['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td> <?php echo htmlspecialchars((string)$r['updated_at'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>    
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    <br>   
    <?php if (isset($q)): ?>
        <a href="./busqueda-xss.php">[Reset]</a>
    <?php endif; ?>       
</body>
</html>