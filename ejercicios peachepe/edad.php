<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ceeseese.css">
</head>
<body>
    <form action="" method="POST">
    <div class="back">
    <h1>Calculadorita de edaditas</h1>
    <h3>Ingrese su edad</h3>
    <input type="number" id="edadInput" name="edadInput" placeholder="Ingrese su edad">
    <button type="submit">Calcular</button>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $edad = $_POST["edadInput"];
    $dias = $edad * 365;
    $horas = $dias * 24;
    $minutos = $horas * 60;
    $segundos = $minutos * 60;
    $semanas = $dias / 7; 
    $sreentime = (($edad - 4)* 365 * 24)/5;

    $semanas = round($semanas, 2);
    $sreentime = round($sreentime, 2);

    echo "<br>Usted a vivido aproximadamente: ";
    echo $dias . " dias, ";
    echo $horas . " horas, ";
    echo $minutos . " minutos, ";
    echo $segundos . " segundos, ";
    echo $semanas . " semanas, ";
    echo $sreentime . " tiempo en pantalla.";
    }
    ?>
    </div>
    </form>
</body>
</html>