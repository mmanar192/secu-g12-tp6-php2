<?php
  session_start();   //lancer une session slide 125
  if (!isset($_SESSION['persons'])) {
   $_SESSION['persons']=[    //stoquer dans la session slide 125
           ['nom'=>'Nom1','prenom'=>'Prenom1','points'=> 5],
           ['nom'=>'Nom2','prenom'=>'Prenom2','points'=> 5],
           ['nom'=>'Nom3','prenom'=>'Prenom3','points'=> 5]
           ];  }
   $persons = $_SESSION['persons']; 
         
    $total_ponts=0;
?>
<html>
    <head>
        <link rel="stylesheet" href="style.CSS" />
    </head>
    <body>
    
     <div id="table_container">
        <table  border="1" >
            <tr>
                <th class="col_number"> N</th>
                <th class="col_text"> Nom </th>
                <th class="col_text"> Prenom </th>
                <th class="col_number"> Points </th>
                <th class="col_check" > select </th> 
            </tr>
           <?php
           $i=1;
          
           foreach($persons as $person){
             $total_ponts+=$person['points'];
           ?>
            <tr>
                <td class="col_number"><?php echo $i; ?> </td>
                <td class="col_text"><?php echo $person['nom']; ?></td>
                <td class="col_text"> <?php echo $person['prenom']; ?></td>
                <td class="col_number"><?php echo $person['points']; ?></td>
                <td class="co_check"> <input type = "checkbox"/> </td>
            </tr>
           <?php
            $i++;};
            $count= count($persons);
            $_SESSION['lignes']= $count;
            $_SESSION['points']=$total_ponts;
           ?>
          
        </table>
        
         <div id="container_summary"> 
              <p id="p1"><?php echo $count ?> ligne(s)</p>
              <p id="p2"></p>
              <p id="p3"> Total point(s) = <?php echo $total_ponts ?></p>
         </div>
     
        <div id="container_btn">
       <button id="console_btn" onclick="window.location.href='dataJson.php'" > Console Tableau</button>
       <button id="delete_btn" onclick="window.location.href='formDelete.php'" > Supprimer</button>
       <button id="add_btn" onclick="window.location.href='formAdd.php'">Ajouter </button>
       </div>
       
    </div>
   
    </body>
</html>