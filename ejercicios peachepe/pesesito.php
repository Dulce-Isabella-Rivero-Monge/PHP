<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ceeseese.css">
</head>
<body>
    <form action="pesesito.php" method="POST">
    <div class="back">
    <h1>Calculadorita de pesesito corporalito</h1>
    <h3>Ingrese su pesito</h3>
    <input type="text" id="pesoInput" name="pesoInput" placeholder="Ingrese su peso">
    <h3>Ingrese su alturita</h3>
    <input type="text" id="alturaInput" name="alturaInput" placeholder="Ingrese su altura en metros"><br><br>
    <button type="submit">Calcular</button>
    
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

    </div>
    </form>
</body>
</html>