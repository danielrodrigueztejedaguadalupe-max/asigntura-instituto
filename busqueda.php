<?php
require "datos.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Búsqueda</title>
</head>
<body>
    <h1>Búsqueda de asignaturas</h1>
    <form method="get" action="busqueda.php">
        <select name="curso">
            <option value="1º">1º DAW</option>
            <option value="2º">2º DAW</option>
        </select>
        <input type="text" name="profesor" placeholder="Profesor (opcional)">
        <input type="submit" value="Buscar">
    </form>
<?php
   if (isset($_GET["curso"])) {
    $curso = $_GET["curso"];
    $profesor = $_GET["profesor"];
    $encontradas = 0;

    echo "<h2>Asignaturas de " . $curso . " DAW</h2>";
    echo "<ul>";

    foreach ($asignaturas as $asignatura) {
        if ($asignatura["curso"] == $curso && ($profesor == "" || stripos($asignatura["profesor"], $profesor) !== false)) {
            $encontradas++;
            echo "<li>" . $asignatura["nombre"] . " - " . $asignatura["horas"] . " horas - " . $asignatura["profesor"] . "</li>";
        }
    }

    echo "</ul>";

    if ($encontradas == 0) {
        echo "<p>No hay ninguna asignatura que cumpla el filtro.</p>";
    }
}
?>
    <a href="index.php">Volver</a>
</body>
</html>