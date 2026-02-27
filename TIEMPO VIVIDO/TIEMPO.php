<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=;, initial-scale=1.0">
    <title>Calculadora  de tiempo vivido</title>
</head>
<body>
    <?php
    echo"Calculadora de tiempo vivido ";
    $edad = 16;
    $dias = $edad * 365;
    $horas = $dias * 24;
    $minutos = $horas * 60;
    $semanas = floor($dias / 7);
    $segundos = $minutos * 60;
    $pantalla = (($edad - 7) * 365)*3; 
    echo "<br>Has vivido aproximadamente $dias días, $horas horas y $minutos minutos.";
    echo "<br>También has vivido aproximadamente $semanas semanas y $segundos segundos.";
    echo "<br>Si aproximamos que empezaste a usar pantallas a los 7 años, aproximadamente has usado pantallas durante $pantalla días.";
    ?>
</body>
</html>