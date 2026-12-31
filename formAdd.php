<!DOCTYPE html>
<html lang="en">
<head>
   <link rel="stylesheet" href="style.CSS" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  
     <form id="form_container" action="addPerson.php" method="POST">    <!--post methode slide 91-->           
       <div class="form_group"> 
               <label class="form_label"> Nom:</label>
               <input id="form_nom" type="text"  class="form_field" name="nom">
            </div>
            <div  class="form_group">          
               <label class="form_label"> Prenom: </label>
               <input id="form_prenom" type="text"  class="form_field" name="prenom">      
            </div>
            <div  class="form_group">
               <label class="form_label"> Points:</label>
               <input id="form_points" type="number" class="form_field" name="points" >
            </div>
            
            <button id="add_btn" type="submit" > Ajouter </button>
     </form>
    <button id="annul_btn" onclick="window.location.href='index.php'" > Annuler</button>
</body>
</html>