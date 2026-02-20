<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="CSS/test.CSS">
</head>
<body>
    <form method="POST">
    <h1>Test de Compatibilidad</h1>
    <h2>Ingrese el primer nombre</h2>
    <input type="text" name="nomb1" placeholder="Primer Nombre">
    <h2>Ingrese el segundo nombre</h2>
    <input type="text" name="nomb2" placeholder="Segundo Nombre">
    <input type="submit" value ="Calcular">
    </form>
</body>
<?php
     if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom1=$_POST['nomb1'];
    $nom2=$_POST['nomb2'];
    $alias=0;
    $por=random_int(0,30);
    $lon1=strlen($nom1);
    $lon2=strlen($nom2);
    $pal="a";

    $por=$por+$lon1+$lon2;

    if (str_contains($nom1,$pal)) {
        $por=$por+15;
    }
    if (str_contains($nom2,$pal)) {
        $por=$por+15;
    }

    $alias=substr($nom1,0,2).substr($nom2,0,2);

    echo $por;
    echo $alias;
    }
    ?>
</html>