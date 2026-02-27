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
    <h1>Calculadorita frasesitas</h1>
    <h3>Ingrese su frase</h3>
    <input type="text" id="fraseInput" name="fraseInput" placeholder="Ingrese su frase">
    <button type="submit">Calcular</button>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $frase = $_POST["fraseInput"];
    $porCu = 0;
    $porCr = 0;
    $porRa = 0;  

    $porCu = random_int(0, 55);
    $porCr = random_int(0, 55);
    $porRa = random_int(0, 55);

    if (str_contains($frase, "Amor") || str_contains($frase, "Cielo") || str_contains($frase, "Corazón") || str_contains($frase, "Vida") || str_contains($frase, "Luz") || str_contains($frase, "Alma") || str_contains($frase, "Sol") || str_contains($frase, "Cariño") || str_contains($frase, "Ángel") || str_contains($frase, "Ternura")) {
        $porCu = $porCu + 20;
    }
    if (str_contains($frase, "vv") || str_contains($frase, "Jemsen") || str_contains($frase, "hotel") || str_contains($frase, "transilvania") || str_contains($frase, "soporte") || str_contains($frase, "pilates") || str_contains($frase, "six") || str_contains($frase, "seven") || str_contains($frase, "brainrot") || str_contains($frase, "matcha")) {
        $porCr = $porCr + 20;
    }
    if (str_contains($frase, ":v") || str_contains($frase, "therian") || str_contains($frase, "furro") || str_contains($frase, "riko") || str_contains($frase, "gay") || str_contains($frase, "lesbiana") || str_contains($frase, "foid") || str_contains($frase, "moid") || str_contains($frase, "void") || str_contains($frase, "boid")) {
        $porRa = $porRa + 20;
    }
    if ($frase == str_contains($frase, "meta")) {
        $porCu = $porCu + 15;
        $porCr = $porCr + 15;
        $porRa = $porRa + 15;
    }
    if ($frase == str_contains($frase, "sueños")) {
        $porCu = $porCu + 15;
        $porCr = $porCr + 15;
        $porRa = $porRa + 15;
    }

    if ($frase == str_contains($frase, "sueños")) {
        $porCu = $porCu + 15;
        $porCr = $porCr + 15;
        $porRa = $porRa + 15;
    }

    echo "<br>Su frase es cursi un: ";
    echo $porCu;
    echo "%";
    echo "<br>Su frase es cringe un: ";
    echo $porCr;
    echo "%";
    echo "<br>Su frase es random un: ";
    echo $porRa;
    echo "%";
    }
    ?>
    </div>
    </form>
</body>
</html>