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
    <title>Acceuil</title>
</head>

<body>

<?php

try {

    $a = 24;
    $b = 18;

    if(!is_int($a) || !is_int($b)){
        throw new Exception("Les nombres doivent être entiers");
    }

    while($b != 0){
        $temp = $b;
        $b = $a % $b;
        $a = $temp;
    }

    echo "PGCD = " . $a;

} catch(Exception $e) {
    echo $e->getMessage();
}

?>


</body>
</html>