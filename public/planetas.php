
<?php

// Arreglo asociativo de los planetas
$planetas = [
    [
        "nombre" => "Mercurio",
        "descripcion" => "Es el planeta más cercano al Sol y el más pequeño del sistema solar."
    ],
    [
        "nombre" => "Venus",
        "descripcion" => "Es el segundo planeta del sistema solar y el más caliente debido a su densa atmósfera."
    ],
    [
        "nombre" => "Tierra",
        "descripcion" => "Es el tercer planeta del sistema solar y el único conocido que alberga vida."
    ],
    [
        "nombre" => "Marte",
        "descripcion" => "Es conocido como el planeta rojo debido al óxido de hierro presente en su superficie."
    ],
    [
        "nombre" => "Júpiter",
        "descripcion" => "Es el planeta más grande del sistema solar y tiene la Gran Mancha Roja."
    ],
    [
        "nombre" => "Saturno",
        "descripcion" => "Es famoso por sus anillos formados principalmente por hielo y rocas."
    ],
    [
        "nombre" => "Urano",
        "descripcion" => "Es un gigante helado que gira prácticamente de lado."
    ],
    [
        "nombre" => "Neptuno",
        "descripcion" => "Es el planeta más alejado del Sol y se caracteriza por sus fuertes vientos."
    ]
];

function mostrarPlaneta($planeta) {
    echo "<h2>" . htmlspecialchars($planeta["nombre"]) . "</h2>";
    echo "<p>" . htmlspecialchars($planeta["descripcion"]) . "</p>";
}

$numero = filter_input(INPUT_GET, 'planeta', FILTER_VALIDATE_INT);

$totalPlanetas = count($planetas);

if (!isset($_GET['planeta'])) {

    echo "No se indicó ningún número de planeta.";

} elseif ($numero === false || $numero === null || $numero < 1) {

    echo "El número de planeta no es válido.";

} elseif ($numero > $totalPlanetas) {

    echo "El número de planeta no es válido. Solo existen $totalPlanetas planetas.";

} else {

    mostrarPlaneta($planetas[$numero - 1]);

}

?>
