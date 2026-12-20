<?php
    include('../inc/topbar.php');
    

    if($_SESSION['role'] == 'users'){
        include('sidebar1.php');
    }else{
        include('sidebar.php');
    }
?>