<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Operadores PHP</title>
    <link rel="stylesheet" href="PS.css">
</head>
<body>

<div class="container">

<?php
echo "<h1>Problemas de Operadores Aritméticos en PHP</h1>";
echo "<p>Eduardo González, 8-1018-1193 </p>";

// Problema 1
echo "<h2>Problema 1: Suma</h2>";
$numero1 = 5;
$numero2 = 3;
$resultado_suma = $numero1 + $numero2;
echo "<div class='resultado'>Suma: $numero1 + $numero2 = $resultado_suma</div>";

// Problema 2
echo "<h2>Problema 2: Resta</h2>";
$numero1 = 10;
$numero2 = 4;
$resultado_resta = $numero1 - $numero2;
echo "<div class='resultado'>Resta: $numero1 - $numero2 = $resultado_resta</div>";

// Problema 3
echo "<h2>Problema 3: Multiplicación</h2>";
$numero1 = 7;
$numero2 = 3;
$resultado_multiplicacion = $numero1 * $numero2;
echo "<div class='resultado'>Multiplicación: $numero1 * $numero2 = $resultado_multiplicacion</div>";
?>

</div>

</body>
</html>