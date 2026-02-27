<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculando su IMC</title>
</head>
<body>
    <form action="masobich.php" method="POST">
        <label for="peso">Peso (kg):</label>
        <input type="text    " name="peso" required><br><br>
        <label for="altura">Altura (m):</label>
        <input type="text"  name="altura" required><br><br>
        <input type="submit" value="Calcular IMC">
    </form>
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $peso = $_POST["peso"];
        $altura = $_POST["altura"];
        if ($altura > 0) {
            $imc =( $peso / ($altura * $altura));
            echo "<br>Tu IMC es: " . round($imc, 2);
            if ($imc < 18.5) {
                echo " (Bajo peso)";
            } elseif ($imc >= 18.5 && $imc < 25) {
                echo " (Peso normal)";
            } elseif ($imc >= 25 && $imc < 30) {
                echo " (Sobrepeso)";
            } else {
                echo " (Obesidad)";
            }
        } 
    }
    ?>
</body>
</html>