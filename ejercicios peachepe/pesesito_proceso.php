<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = floatval($_POST["pesoInput"]);
    $altura = floatval($_POST["alturaInput"]);
    $imc = $peso / ($altura * $altura);
    echo $imc;
    $imc = round($imc, 2);

    if ($imc < 18.5) {
        echo "<br>Usted esta bajo de peso.";
    } elseif ($imc >= 18.5 && $imc < 25) {
        echo "<br>Usted tiene un peso normal.";
    } elseif ($imc >= 25 && $imc < 30) {
        echo "<br>Usted tiene sobrepeso.";
    } else {
        echo "<br>Usted tiene obesidad.";
    }

    echo "<br>Su pesesito corporalito es: ";
    echo $imc;
    }
    ?>