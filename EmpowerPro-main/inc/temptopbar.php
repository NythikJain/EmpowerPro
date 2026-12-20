<?php 
session_start();
// echo "Role: " . (isset($_SESSION['role']) ? $_SESSION['role'] : 'Not Set');

error_reporting(1);
include('../database/connect.php'); 
include('../database/connect2.php'); 

// Set time zone
date_default_timezone_set('Africa/Lagos');
$current_date = date('Y-m-d H:i:s');

// Fetch user data
$email = $_SESSION["login_email"];
$stmt = $dbh->prepare("SELECT * FROM tblemployee WHERE email = ?");
$stmt->execute([$email]);
$rowaccess = $stmt->fetch();
$fullname = $rowaccess['fullname'];  
$phone = $rowaccess['phone'];  
$photo = $rowaccess['photo'];  
$email = $rowaccess['email'];  
$employeeID = $rowaccess['employeeID'];  
$leave_status = $rowaccess['leave_status'];  
$basic_salary = $rowaccess['basic_salary']; 
$gross_pay = $rowaccess['gross_pay']; 

$logo = 'image/logo.jpg';
$logo2 = 'image/logo.jpg';

// System setting
$sitename = 'Employee Management System';

// Admin - Validate the session role


$username = $_SESSION["admin-username"];
$role = $_SESSION['role'];  // Get role from session

// Use prepared statements to prevent SQL injection
$stmt = $dbh->prepare("SELECT username, id, photo, role, email FROM {$role} WHERE username = ?");
$stmt->execute(params: [$username]);
$row_admin = $stmt->fetch();

// Check if the query returned a result
if ($row_admin) {
    $admin_fullname = $row_admin['username'];  
    $admin_photo = $row_admin['photo'];  
} else {
    echo "Admin not found.";
}
?>
