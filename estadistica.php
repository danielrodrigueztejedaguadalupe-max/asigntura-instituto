<?php
require "datos.php";

$horasPrimero = 0;
$horasSegundo = 0;
$masHoras = $asignaturas[0];

foreach ($asignaturas as $asignatura) {
    if ($asignatura["curso"] == "1º") {
        $horasPrimero = $horasPrimero + $asignatura["horas"];
    } else {
        $horasSegundo = $horasSegundo + $asignatura["horas"];
    }

    if ($asignatura["horas"] > $masHoras["horas"]) {
        $masHoras = $asignatura;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Estadísticas</h1>
    <?php 
    echo "<p>Total de horas semanales de 1º: " . $horasPrimero . "</p>";
    echo "<p>Total de horas semanales de 2º: " . $horasSegundo . "</p>";
    echo "<p>Asignatura con más horas: " . $masHoras["nombre"] . " (" . $masHoras["horas"] . " horas)</p>";
    ?>
    <a href='index.php'>Volver</a>"
</body>
</html>