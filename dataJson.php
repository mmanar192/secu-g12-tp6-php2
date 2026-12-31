<?php
 session_start();

   $json = json_encode([
    "data" => array_values($_SESSION['persons']),
    "lignes" => $_SESSION['lignes'] ,
    "points" => $_SESSION['points']
   ]);
   echo "<pre>".$json."</pre>";
   ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.CSS" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <button id="retour_btn" onclick="window.location.href='index.php'" > Annuler</button>
</body>
</html>
