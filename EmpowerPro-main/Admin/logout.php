
<?php  
// Start a new session to ensure we are using the same session
session_start();

// Destroy the current session
session_destroy();

// Redirect the user to the login page
header('Location: login.php');
exit;
?>