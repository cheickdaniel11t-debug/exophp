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
      <script src="exercice7.php"></script>
       <script src="activité1.php"></script>
    <title>Acceuil</title>
</head>
<body>
<?php

$nombre1 = 20;
$nombre2 = 10;

echo "Somme : " . ($nombre1 + $nombre2) . "<br>";
echo "Différence : " . ($nombre1 - $nombre2) . "<br>";
echo "Produit : " . ($nombre1 * $nombre2) . "<br>";
echo "Quotient : " . ($nombre1 / $nombre2) . "<br>";

if($nombre1 > $nombre2){
    echo "$nombre1 est supérieur à $nombre2";
}
elseif($nombre1 < $nombre2){
    echo "$nombre1 est inférieur à $nombre2";
}
else{
    echo "Les deux nombres sont égaux";
}
?>
</body>
</html>