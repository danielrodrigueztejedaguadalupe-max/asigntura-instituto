<?php
require "datos.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado</title>
</head>
<body>
    <h1>Listado de asignaturas</h1>
    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Curso</th>
            <th>Horas semanales</th>
            <th>Profesor</th>
        </tr>
        <?php 
        foreach ($asignaturas as $asignatura){ 
            echo "<tr>";
            echo "<td>".$asignatura["nombre"]. "</td>";
            echo "<td>". $asignatura["curso"]. "</td>";
            echo "<td>".$asignatura["horas"]."</td>";
            echo "<td>".$asignatura["profesor"] "</td>";
            echo "</tr>"
        }
        ?>
    </table>
    <?php echo "<p> Total de asignatura: ".count($asignatura). "</p>" ?>
    <a href="index.php">Volver</a>
</body>
</html>