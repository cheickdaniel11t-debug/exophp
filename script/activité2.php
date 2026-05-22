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
       <script src="activité2.php"></script>
    <title>Acceuil</title>
</head>

<body>

<?php

$nombre = 5;

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Multiplication</th><th>Résultat</th></tr>";

for($i = 1; $i <= 10; $i++){
    echo "<tr>";
    echo "<td>$nombre x $i</td>";
    echo "<td>" . ($nombre * $i) . "</td>";
    echo "</tr>";
}

echo "</table>";

?>


</body>
</html>