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
    <title>Acceuil</title>
</head>

<body>

<?php

$tableau = [];

for($i = 11; $i <= 36; $i++){
    $tableau[$i] = chr($i + 54);
}

echo "<h3>Boucle for</h3>";

for($i = 11; $i <= 36; $i++){
    echo $i." => ".$tableau[$i]."<br>";
}

echo "<h3>Boucle foreach</h3>";

foreach($tableau as $indice => $valeur){
    echo $indice." => ".$valeur."<br>";
}

?>
</body>
</html>