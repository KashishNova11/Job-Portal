<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:admin_login.php");
    }
    include("config.php");
    if(isset($_GET['id']))
    {
        $id=$_GET['id'];
        $query="SELECT * FROM job_role WHERE job_id='$id'";
        $result=mysqli_query($conn,$query);
        $row=mysqli_fetch_array($result);
        if(!$result)
        {
            die("query failed.".mysqli_error());
        }
        else
        {
            $job_role=$row['job_role'];
            $c_nm=$row['c_nm'];
            $skill=$row['skill'];
            $description=$row['description'];
        }
    }
    
    if(isset($_POST['submit']))
    {
        $idnew=$_GET['id_new'];
        $job_role=$_POST['job_role'];
        $c_nm=$_POST['c_nm'];
        $skill=$_POST['skill'];
        $description=$_POST['description'];
    
        $query="UPDATE `job_role` SET `job_role`='$job_role',`c_nm`='$c_nm',`skill`='$skill',`description`='$description' WHERE `job_id`='$idnew'";

        $result=mysqli_query($conn,$query);

        if($result)
        {
            header("location:admin_job.php?update_job_msg=Data updated successfully.");
        }
    }
    $query="SELECT * FROM company";
    $result=mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" 
        name="viewport" 
        content="width=device-width, initial-scale=1.0">
    <title> Update Job </title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
    
</head>
<body>
    <div class="admin-job-form-container">
        <center>
        <form action="admin_job_edit.php?id_new=<?php echo $id;?>" method="post"  enctype="multipart/form-data">
            <table class="table">
                <thead>
                    <tr>
                        <th colspan='2'>
                        <h1 class="regi-login">Edit Job</h1>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th><label>Job Role</label></th>
                        <td>
                            <input class="input" type="text"name="job_role" value="<?php echo $row['job_role']; ?>" placeholder="Enter Job Role" required/>
                        </td>
                    </tr>
                    <tr>
                        <th><label>Company Name</label></th>
                        <td><input class="input" type="text" name="c_nm" value="<?php echo $row['c_nm'] ?>" placeholder="Enter Company Name" readonly required/></td>
                    </tr>
                    <tr>
                        <th><label>Skill</label></th>
                        <td><input class="input" type="textarea" name="skill" value="<?php echo $row['skill'] ?>"placeholder="Enter Job Skill"/></td>
                    </tr>
                    <tr>
                        <th><label>Description</label></th>
                        <td><input class="input" type="textarea" name="description" value="<?php echo $row['description'] ?>" placeholder="Enter Job Description"/></td>
                    </tr>
                    <tr>
                        <th colspan="2">
                            <input type="submit" name="submit" value="Update Job" class="input form-btn"> 
                        </th>
                    </tr>
                    <tr>
                        <th colspan="2">
                            <a href="admin_home.php" class="button"> Back Home </a>
                        </th>
                    </tr>
                </tbody>
            </table>
        </form>
        </center>
    </div>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>