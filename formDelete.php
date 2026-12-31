<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.CSS" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form class="form_group" action="deletePerson.php" method="POST">  <!--methode post slide 91-->
               <label class="form_label"> ID:</label>
               <input id="form_ID" type="number"  class="form_field" name="id">
               <button id="delete_btn" type="submit" > Supprimer </button>
    </form>
    <button id="annul_btn" onclick="window.location.href='index.php'" > Annuler</button>
</body>
</html>