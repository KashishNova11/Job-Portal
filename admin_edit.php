<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:admin_login.php");
    }
    include "config.php";
    if(isset($_GET['id']))
    {
        $id=$_GET['id'];
        $query="SELECT * FROM company WHERE c_id='$id'";
        $result=mysqli_query($conn,$query);
        if(!$result)
        {
            die("query failed.".mysqli_error());
        }
        else
        {
            $row=mysqli_fetch_array($result);
            $c_nm=$row['c_nm'];
            $c_website=$row['c_website'];
            $c_profile=$row['c_profile'];
            $job_role=$row['job_role'];
            $job_location=$row['job_location'];
            $package=$row['package'];
            $training=$row['training'];
            $join_date=$row['join_date'];
            $stipend=$row['stipend'];
            $bond=$row['bond'];
            $edu_quali=$row['edu_quali'];
        }
    }
    
    if(isset($_GET['id_new']))
    {
        $idnew=$_GET['id_new'];
        $c_nm=$_POST['c_nm'];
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
        
        if($_FILES['c_img']['name']!='')
        {
            $c_img=$_FILES['c_img']['name'];
            move_uploaded_file($_FILES['c_img']['tmp_name'],"img/company/".$_FILES['c_img']['name']);
            
            $query="UPDATE `company` SET `c_nm`='$c_nm',`c_website`='$c_website',`c_profile`='$c_profile',`job_role`='$job_role',`job_location`='$job_location',`package`='$package',`training`='$training',`join_date`='$join_date',`stipend`='$stipend',`bond`='$bond',`edu_quali`='$edu_quali',`c_img`='$c_img' WHERE `c_id`='$idnew'";

            $result=mysqli_query($conn,$query);

            if($result)
            {
                $old_image=$_POST['old_image'];
                move_uploaded_file($_FILES['c_img']['tmp_name'],"img/company/".$_FILES['c_img']['name']);
                unlink("img/company/".$old_image);
                header("location:admin_company.php?update_msg=Data updated successfully.");
            }
        }
        else 
        {
            $query="UPDATE `company` SET `c_nm`='$c_nm',`c_website`='$c_website',`c_profile`='$c_profile',`job_role`='$job_role',`job_location`='$job_location',`package`='$package',`training`='$training',`join_date`='$join_date',`stipend`='$stipend',`bond`='$bond',`edu_quali`='$edu_quali' WHERE `c_id`='$idnew'";

            $result=mysqli_query($conn,$query);

            if($result)
            {
                header("location:admin_company.php?update_msg=Data updated successfully.");
            }
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Company</title>
    
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
<div class="admin-form-container">
        <center>
        <form action="admin_edit.php?id_new=<?php echo $id;?>" method="post"  enctype="multipart/form-data">
            <table class="table">
                <thead>
                    <tr>
                        <th colspan='2'>
                        <h1 class="regi-login">Edit Company</h1>
                        </th>
                    </tr>
                </thead>
                <tbody>
                <tr>
                    <th><label>Company Name</label></th>
                    <td><input class="input" type="text" name="c_nm" value="<?php echo $row['c_nm'] ?>"/></td>
                </tr>
                <tr>
                    <th><label>Company Logo</label></th>
                    <td>
                        <input type="hidden" name="old_image" value="<?=$row['c_img'];?>"/>
                        <input class="input" type="file" name="c_img" accept="image/*"/>
                    </td>
                </tr>
                <tr>
                    <th><label>Website</label></th>
                    <td><input class="input" type="text" name="c_website" value="<?php echo $row['c_website'] ?>"/></td>
                </tr>
                <tr>
                    <th><label>Profile</label></th>
                    <td><input class="input" type="textarea" name="c_profile" value="<?php echo $row['c_profile'] ?>"/></td>
                </tr>
                <tr>
                    <th><label>Job Role</label></th>
                    <td><input class="input" type="text" name="job_role" value="<?php echo $row['job_role'] ?>"/></td>
                </tr>
                <tr>
                    <th><label>Job Location</label></th>
                    <td><input class="input" type="text" name="job_location" value="<?php echo $row['job_location'] ?>" /></td>
                </tr>
                <tr>
                    <th><label>Package</label></th>
                    <td><input class="input" type="text" name="package" value="<?php echo $row['package'] ?>"/></td>
                </tr>
                <tr>
                    <th><label>Training</label></th>
                    <td><input class="input" type="text"name="training" value="<?php echo $row['training'] ?>"/></td>
                </tr>
                <tr>
                    <th><label>Join Date</label></th>
                    <td><input class="input" type="text" name="join_date" value="<?php echo $row['join_date'] ?>"/></td>
                </tr>
                <tr>
                    <th><label>Stipend</label></th>
                    <td><input class="input" type="text" name="stipend" value="<?php echo $row['stipend'] ?>"/></td>
                </tr>
                <tr>
                    <th><label>Bond</label></th>
                    <td><input class="input" type="text" name="bond" value="<?php echo $row['bond'] ?>"/></td>
                </tr>
                <tr>
                    <th><label>Educational Qualification</label></th>
                    <td><input class="input" type="text" name="edu_quali" value="<?php echo $row['edu_quali'] ?>"/></td>
                </tr>
                <tr>
                    <th colspan="2">
                        <input type="submit" name="submit" value="Update Company" class="input form-btn"> 
                    </th>
                </tr>
                <tr>
                    <th colspan="2">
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