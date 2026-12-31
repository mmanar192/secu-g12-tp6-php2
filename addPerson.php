
<?php 
session_start(); //lancer une session slide 125
  $new_person = [
        'nom' => $_POST['nom'],
        'prenom' => $_POST['prenom'],
        'points' => $_POST['points']
    ];

  $_SESSION['persons'][] = $new_person;


header('Location: index.php');
exit;
?>