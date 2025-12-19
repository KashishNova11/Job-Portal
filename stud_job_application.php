<?php 
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:stud_login.php");
    }
    include "config.php";
    if(isset($_POST['submit']))
    {
        $name=$_POST['name'];
        $gender=$_POST['gender'];
        $cno=$_POST['cno'];
        $email=$_POST['email'];
        $image=$_FILES['image']['name'];
        $address=$_POST['address'];
        $city=$_POST['city'];
        $state=$_POST['state'];
        $country=$_POST['country'];
        $c_nm=$_POST['c_nm'];
        $job_role=$_POST['job_role'];

        
        if(file_exists("img/applied/".$_FILES['image']['name']))
        {
            $filename=$_FILES['image']['name'];
            $_SESSION['status']="Image Already Exists ".$filename;
        }
        else
        {
            $insert = "INSERT INTO `job_applied`(`name`,`gender`,`cno`,`email`,`image`,`address`,`city`,`state`,`country`,`c_nm`,`job_role`) VALUES ('$name','$gender','$cno','$email','$image','$address','$city','$state','$country','$c_nm','$job_role')";

            $result = mysqli_query($conn,$insert);

            if($result)
            {
                move_uploaded_file($_FILES['image']['tmp_name'],"img/applied/".$_FILES['image']['name']);
                header("location:stud_company.php?applied_msg=Applied Successfully");
            }
            else
            {
                header("location:stud_company.php?applied_msg=Not Applied.");
            }
        }
        
    }

    if(isset($_GET['id']))
    {
        $company_id = $_GET['id'];

        // Get company detail
        $query = "SELECT * FROM company WHERE c_id='$company_id'";
        $result = mysqli_query($conn,$query);
        if(!$result)
        {
            die("query failed.".mysqli_error());
        }
        else
        {
            $row=mysqli_fetch_array($result);
            $c_nm=$row['c_nm'];
            $job_role=$row['job_role'];
        }
    }

    $id = $_SESSION['id'];  
    $query1="SELECT * FROM register WHERE id='$id'";
    $result1=mysqli_query($conn,$query1);
    $row1=mysqli_fetch_assoc($result1);

    // Get all job roles for this company
    $query_jobs = "SELECT * FROM job_role WHERE c_id='$company_id'";
    $result_jobs = mysqli_query($conn, $query_jobs);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Applied Form</title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">

</head>
<body>
<div class="admin-form-container">
        <center>
        <form action="" method="post" enctype="multipart/form-data">
            <table class="table">
                <thead>
                    <tr>
                        <th colspan='2'>
                        <h1 class="regi-login">Job Applicaton Form</h1>
                        </th>
                    </tr>
                </thead>
                <tbody>
                <tr>
                    <th><label>Student Name </label></th>
                    <td><input class="input" type="text" name="name" value="<?php echo $row1['name']; ?>" readonly/></td>
                </tr>
                <tr>
                    <th><label>Gender</label></th>
                    <td>
                        <input type="radio" name="gender" value="male"> Male&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
                        <input type="radio" name="gender" value="female"> Female
                    </td>
                </tr>
                <tr>
                    <th><label>Contact No.</label></th>
                    <td><input class="input" type="text" name="cno" value="<?php echo $row1['cno']; ?>" readonly/></td>
                </tr>
                <tr>
                    <th><label>Email</label></th>
                    <td><input class="input" type="email" name="email" value="<?php echo $row1['email']; ?>" readonly/></td>
                </tr>
                <tr>
                    <th><label>Profile Photo</label></th>
                    <td><input class="input" type="file" id="image" name="image" accept="img/applied/*"/></td>
                </tr>
                <tr>
                    <th><label>Address</label></th>
                    <td><input class="input" type="textarea" name="address" placeholder="Enter Address" required/></td>
                </tr>
                <tr>
                    <th><label>City</label></th>
                    <td><input class="input" type="text" name="city" placeholder="Enter Your City" required/></td>
                </tr>
                <tr>
                    <th><label>State</label></th>
                    <td><input class="input" type="text" name="state" placeholder="Enter Your State" /></td>
                </tr>
                <tr>
                    <th><label>Country</label></th>
                    <td><input class="input" type="text" name="country" placeholder="Enter Your Country" /></td>
                </tr>
                <tr>
                    <th><label>Company Name</label></th>
                    <td><input class="input" type="text" name="c_nm" value="<?php echo $row['c_nm']; ?>" readonly/></td>
                </tr>
                <tr>
                    <th><label>Job Role</label></th>
                    <td>
                    <select class="select" name="job_role">
                        <option class="option"> SELECT </option>
                        <?php
                        while($row_job = mysqli_fetch_assoc($result_jobs))
                            {
                            ?>
                                <option class="option" value="<?php echo $row_job['job_role']; ?>">
                                    <?php echo $row_job['job_role']; ?>
                                </option>
                            <?php
                            }
                        ?>
                    </select>
                    </td>
                </tr>
                <tr>
                    <th colspan="2">
                        <input type="submit" name="submit" value="Apply" class="input form-btn"> 
                    </th>
                </tr>
                <tr>
                    <th colspan="2">
                        <a href="stud_home.php" class="button"> Back Home </a>
                    </th>
                </tr>
            </table>
        </form>
        </center>
    </div>
     <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>

