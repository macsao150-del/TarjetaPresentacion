<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tarjeta de presentación</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php
$nombre = "Asher Martínez";
$edad = 20;
$ciudad = "Mazatlán";
$carrera = "Tecnologías de la Información";
?>

<div class="tarjeta">
    <ul>
        <li><?php echo "<strong>Nombre:</strong> " . $nombre; ?></li>
        <li><?php echo "<strong>Edad:</strong> " . $edad . " años"; ?></li>
        <li><?php echo "<strong>Ciudad:</strong> " . $ciudad; ?></li>
        <li><?php echo "<strong>Carrera:</strong> " . $carrera; ?></li>
    </ul>
</div>

</body>
</html>

