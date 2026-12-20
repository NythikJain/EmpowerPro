<?php
include('../inc/topbar.php');
if(empty($_SESSION['admin-username']))
    {
      header("Location: login.php");
    }
$id= $_GET['uid'];
if($id != 'admin'){
  $sql = "DELETE FROM users WHERE username=?";
  $stmt= $dbh->prepare($sql);
  $stmt->execute([$id]);
  
  header("Location: user-record.php");
}else{
  echo "<script>alert('You cannot delete admin account');</script>
  <a href='user-record.php'> Go Back </a>";
}
 ?>
