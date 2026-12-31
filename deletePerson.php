<?php
 session_start();
 $id=$_POST['id']-1;
unset($_SESSION['persons'][$id]);
$_SESSION['persons'] = array_values($_SESSION['persons']);
header('Location: index.php');
exit;
 ?>