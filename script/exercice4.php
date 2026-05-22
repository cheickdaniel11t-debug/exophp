<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Page PHP</title>
    <link rel="stylesheet" href="style.css">
    <script src="exercice3.php"></script>
     <script src="exercice4.php"></script>
    <title>Acceuil</title>
</head>

<body>

<?php

$nombre = 325;
$coups = 0;

while(true){

    $tirage = rand(100,999);
    $coups++;

    if($tirage == $nombre){
        break;
    }
}

echo "Nombre trouvé en $coups coups";

?>
</body>
</html>