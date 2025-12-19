<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:admin_login.php");
    }

    include "config.php";
    if(isset($_POST['submit']))
    {
        $c_nm=$_POST['c_nm'];
        $c_img=$_FILES['c_img']['name'];
        $c_website=$_POST['c_website'];
        $c_profile=$_POST['c_profile'];
        $job_role=$_POST['job_role'];
        $job_location=$_POST['job_location'];
        $package=$_POST['package'];
        $training=$_POST['training'];
        $join_date=$_POST['join_date'];
        $stipend=$_POST['stipend'];
        $bond=$_POST['bond'];
        $edu_quali=$_POST['edu_quali'];

        if(file_exists("img/company/".$_FILES['c_img']['name']))
        {
            $filename=$_FILES['c_img']['name'];
            $_SESSION['status']="Image Already Exists ".$filename;
        }
        else
        {
            $insert = "INSERT INTO `company`(`c_nm`,`c_img`,`c_website`,`c_profile`,`job_role`,`job_location`,`package`,`training`,`join_date`,`stipend`,`bond`,`edu_quali`) VALUES ('$c_nm','$c_img','$c_website','$c_profile','$job_role','$job_location','$package','$training','$join_date','$stipend','$bond','$edu_quali') ";

            $result = mysqli_query($conn,$insert);

            if($result)
            {
                move_uploaded_file($_FILES['c_img']['tmp_name'],"img/company/".$_FILES['c_img']['name']);
                header("location:admin_company.php?insert_msg=Data inserted Successfully.");
            }
            else
            {
                header("location:add_com.php?insert_msg=Data not inserted.");
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" 
        name="viewport" 
        content="width=device-width, initial-scale=1.0">
    <title> Add Company </title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
    
</head>
<body>
    <div class="admin-form-container">
        <center>
            <?php
                if(isset($_SESSION['status']) && $_SESSION != '')
                {
                    
            ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Hey!</strong> <?php echo $_SESSION['status']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"></span>
                    </button>
                </div>
            <?php

                    unset($_SESSION['status']);
                }
            ?>
        <form action="" method="post" enctype="multipart/form-data">
            <table class="table">
                <thead>
                    <tr>
                        <th colspan='2'>
                        <h1 class="regi-login">Add Company</h1>
                        </th>
                    </tr>
                </thead>
                <tbody>
                <tr>
                    <th><label>Company Name </label></th>
                    <td><input class="input" type="text" name="c_nm" placeholder="Enter Company Name" required/></td>
                </tr>
                <tr>
                    <th><label>Company Logo</label></th>
                    <td><input class="input" type="file" id="image" name="c_img" accept="image/*"/></td>
                </tr>
                <tr>
                    <th><label>Website</label></th>
                    <td><input class="input" type="text" id="website" name="c_website" placeholder="Enter Company Website" required/></td>
                </tr>
                <tr>
                    <th><label>Profile</label></th>
                    <td><input class="input" type="textarea" id="profile" name="c_profile" placeholder="Enter Company Profile" required/></td>
                </tr>
                <tr>
                    <th><label>Job Role</label></th>
                    <td><input class="input" type="text" id="job_role" name="job_role" placeholder="Enter Job Role" required/></td>
                </tr>
                <tr>
                    <th><label>Job Location</label></th>
                    <td><input class="input" type="text" id="job_location" name="job_location" placeholder="Enter Company Location" required/></td>
                </tr>
                <tr>
                    <th><label>Package</label></th>
                    <td><input class="input" type="text" id="package" name="package" placeholder="Enter Package" /></td>
                </tr>
                <tr>
                    <th><label>Training</label></th>
                    <td><input class="input" type="text" id="training" name="training" placeholder="Enter Training time" /></td>
                </tr>
                <tr>
                    <th><label>Join Date</label></th>
                    <td><input class="input" type="text" id="join_date" name="join_date" placeholder="Enter Join Date" required/></td>
                </tr>
                <tr>
                    <th><label>Stipend</label></th>
                    <td><input class="input" type="text" id="stipend" name="stipend" placeholder="Enter Stipend"/></td>
                </tr>
                <tr>
                    <th><label>Bond</label></th>
                    <td><input class="input" type="text" id="bond" name="bond" placeholder="Enter Bond" /></td>
                </tr>
                <tr>
                    <th><label>Educational Qualification</label></th>
                    <td><input class="input" type="text" id="edu_quali" name="edu_quali" placeholder="Enter Qualification" required/></td>
                </tr>
                <tr>
                    <th colspan="2">
                        <input type="submit" name="submit" value="Add Company" class="input form-btn"> 
                    </th>
                </tr>
                <tr>
                    <th colspan="2">
                        <a href="admin_company.php" class="button"> View Company </a> &nbsp&nbsp&nbsp
                        <a href="admin_home.php" class="button"> Back Home </a>
                    </th>
                </tr>
            </table>
        </form>
        </center>
    </div>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>
