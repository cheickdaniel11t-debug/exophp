<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Page PHP</title>
    <link rel="stylesheet" href="style.css">
    <script src="exercice3.php"></script>
     <script src="exercice4.php"></script>
      <script src="exercice5.php"></script>
      <script src="exercice6.php"></script>
    <title>Acceuil</title>
</head>

<body>

<?php

$nombre = 7;
$tirage = rand(1, 100);

while($tirage % $nombre != 0){
    $tirage = rand(1, 100);
}

echo "Premier multiple trouvé : $tirage";

?>


</body>
</html>