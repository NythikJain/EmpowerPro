<?php
include('../inc/topbar.php');
if(empty($_SESSION['admin-username']))
{
header("Location: login.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $query = $_POST["query"];

    // Search for an exact match in the database
    $sql = "SELECT answer FROM hr_faq WHERE question LIKE '%$query%'";
    $result = mysqli_query($conn, $sql);
    
    if ($row = mysqli_fetch_assoc($result)) {
        echo $row['answer']; // Return predefined answer
    } else {
        // If no predefined answer, use Python AI model
        $response = shell_exec("python3 chatbot_ai.py " . escapeshellarg($query));
        echo $response;
    }
}
?>
