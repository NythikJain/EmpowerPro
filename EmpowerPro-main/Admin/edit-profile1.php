<?php
$email= $_GET['uid'];
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee_akpoly";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (isset($_POST["btnsave"])) {
    $sql = " update tblemployee set fullname='".$_POST['txtfullname']."',sex='".$_POST['cmdsex']."',dob='".$_POST['txtdob']."',phone='".$_POST['txtphone']."',address='".$_POST['txtaddress']."',qualification='".$_POST['txtqualification']."',dept='".$_POST['cmddept']."',employee_type='".$_POST['cmdemployeetype']."',date_appointment='".$_POST['txtappointment']."',basic_salary='".$_POST['txtbasic_salary']."',gross_pay='".$_POST['txtgross_pay']."' where email='$email'";
    $image= addslashes(file_get_contents($_FILES['avatar']['tmp_name']));
    $image_name= addslashes($_FILES['avatar']['name']);
    $image_size= getimagesize($_FILES['avatar']['tmp_name']);
    move_uploaded_file($_FILES["avatar"]["tmp_name"],"../uploadImage/" . $_FILES["avatar"]["name"]);
    $location="uploadImage/" . $_FILES["avatar"]["name"];
    $sql2 = " update tblemployee set photo='$location' where email='$email'";
    if (mysqli_query($conn, $sql)) {
        if (mysqli_query($conn, $sql2)){
            header("Location: list-employee.php");
        }
        else{
            $_SESSION['error'] = 'Editing Was Not Successful';
        }
    } else {
        $_SESSION['error'] = 'Editing Was Not Successful';
    }
}
// if(isset($_POST["btnsave"]))
// {


//     $image= addslashes(file_get_contents($_FILES['avatar']['tmp_name']));
//     $image_name= addslashes($_FILES['avatar']['name']);
//     $image_size= getimagesize($_FILES['avatar']['tmp_name']);
//     move_uploaded_file($_FILES["avatar"]["tmp_name"],"../uploadImage/" . $_FILES["avatar"]["name"]);
//     $location="uploadImage/" . $_FILES["avatar"]["name"];
			
// $sql2 = " update tblemployee set photo='$location' where email='$email'";
   
//    if (mysqli_query($conn, $sql)) {

// header("Location: list-employee.php");
// }else{
// $_SESSION['error']='Editing Was Not Successful';


// }
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Employee Profile| <?php echo $sitename; ?></title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
    <!-- Morris -->
    <link href="css/plugins/morris/morris-0.4.3.min.css" rel="stylesheet">
    <!-- Gritter -->
    <link href="js/plugins/gritter/jquery.gritter.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style1.css" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="16x16" href="../<?php echo $logo; ?>">
    <style>
    </style>
</head>
<body>

<div class="wrapper wrapper-content animated fadeInRight" style="width: 50%; padding-left: 22%;">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <h5></h5>
                                <div class="ibox-tools">
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>
                                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                                        <i class="fa fa-wrench"></i>
                                    </a>
                                    <!-- <ul class="dropdown-menu dropdown-user">
                                        <li><a href="#">Config option 1</a>
                                        </li>
                                        <li><a href="#">Config option 2</a>
                                        </li>
                                    </ul> -->
                                    <a class="close-link">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>


                            <?php
                            // $servername = "localhost: 3307";
                            // $username = "root";
                            // $password = "";
                            // $dbname = "employee_akpoly";
                            
                            // // Create connection
                            // $conn = mysqli_connect($servername, $username, $password, $dbname);
                            // $email= $_GET['uid'];
                            $sql = "select * from tblemployee where email='$email'";
                            $result = $conn->query($sql);
                            $row = mysqli_fetch_array($result);

                            ?>
                            <div class="ibox-content">
                                <div class="row">
                                    <div class="col-sm-6 b-r">
                                        <h3 class="m-t-none m-b">Edit Employee Profile</h3>
                                        <form action="" method="POST" enctype="multipart/form-data">
                                            <div class="form-group"><strong>
                                                    <label>Fullname</label></strong>
                                                <input type="text" size="77" name="txtfullname" value="<?php echo $row['fullname'];   ?>" class="form-control" required="">
                                            </div>

                                           
                                            <div class="form-group"><label>Sex</label>
                                                <select name="cmdsex" id="cmdsex" class="form-control" required="">
                                                    <option value="<?php echo $row['sex'];   ?>"><?php echo $row['sex'];   ?></option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label>Phone</label> 
                                                <input type="text" size="77" name="txtphone" value="<?php echo $row['phone'];   ?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label>Date of Birth</label> 
                                                <input type="text" size="77" name="txtdob" value="<?php echo $row['dob'];   ?>" class="form-control">
                                            </div>

                                            <div class="form-group">
                                                <label>Address</label> 
                                                <input type="text" size="77" name="txtaddress" value="<?php echo $row['address'];   ?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label>Date of Birth</label> 
                                                <input type="text" size="77" name="txtqualification" value="<?php echo $row['qualification'];   ?>" class="form-control">
                                            </div>
                                            <div class="form-group"><label>Department</label>
                                                <select name="cmddept" id="cmddept" class="form-control" required="">
                                                    <option value="<?php echo $row['dept'];   ?>"><?php echo $row['dept'];   ?></option>
                                                    <option value="Security">Security</option>
                                                    <option value="Bursary">Bursary</option>
                                                    <option value="Student Affairs">Student Affairs</option>
                                                    <option value="Clinic">Clinic</option>
                                                    <option value="ICT">ICT</option>
                                                    <option value="Admin">Admin</option>
                                                    <option value="Science & Technology">Science & Technology</option>
                                                    <option value="Management Technolgy">Management Technolgy</option>
                                                    <option value="Engineering Technology">Engineering Technology</option>
                                                </select>
                                            </div>

                                            <div class="form-group"><label>Employee Type</label>
                                                <select name="cmdemployeetype" id="cmdemployeetype" class="form-control" required="">
                                                <option value="<?php echo $row['employee_type'];   ?>"><?php echo $row['employee_type'];   ?></option>
                                                <option value="Academic">Academic</option>
                                                <option value="Non-Academic">Non-Academic</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Date of Appointment</label> 
                                                <input type="text" size="77" name="txtappointment" value="<?php echo $row['date_appointment'];   ?>" class="form-control">
                                            </div>

                                            <div class="form-group">
                                                <label>Basic Salary</label> 
                                                <input type="number" size="77" name="txtbasic_salary" value="<?php echo $row['basic_salary'];   ?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label>Gross Pay</label> 
                                                <input type="number" size="77" name="txtgross_pay" value="<?php echo $row['gross_pay'];   ?>" class="form-control">
                                            </div>
                                            <div>

                                                <p>&nbsp;</p>
                                                <p>&nbsp;</p>
                                                <p>&nbsp;</p>
                                                <!-- <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit" name="btnsave">
                                                    <div align="centre"><strong><i class="fa fa-paste"></i> Edit</strong></div>
                                                </button> -->
                                            </div>
                                        <!-- </form>
                                        <form  action="" method="POST" enctype="multipart/form-data"> -->
                                            <div class="card-body">

                                    <div class="form-group">
                                                <label for="exampleInputPassword1">Image</label>
                                                <p class="text-center">
                                                    <input type="file" name="avatar" id="avatar" required class="form-control form-control-sm rounded-0" accept="image/png,image/jpeg,image/jpg" onChange="display_img(this)">
                                                </p>

                                                <p class="text-center">
                                            <img src="../<?php echo $row['photo'];    ?>" alt="user image" width="178" height="154" id="logo-img">
                                                </p>
                                        </div>

                                            </div>
                                            <!-- /.card-body -->

                                            <div class="card-footer">
                                            <button type="submit" name="btnsave" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5"></div>
                </div>
                <div class="row"></div>
            </div>
</body>
</html>
