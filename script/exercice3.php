<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Page PHP</title>
    <link rel="stylesheet" href="style.css">
    <script src="exercice3.php"></script>
    <title>Acceuil</title>
</head>

<body>

<?php

do{

    $n1 = rand(1,100);
    $n2 = rand(1,100);
    $n3 = rand(1,100);

    echo "$n1 - $n2 - $n3 <br>";

}while(!($n1 % 2 == 0 && $n2 % 2 != 0 && $n3 % 2 != 0));

echo "Suite trouvée";

?>
</body>
</html>