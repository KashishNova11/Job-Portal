<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:admin_login.php");
    }

    include "config.php";
    if(isset($_POST['submit']))
    {
        $job_role=$_POST['job_role'];
        $c_nm=$_POST['c_nm'];
        $skill=$_POST['skill'];
        $description=$_POST['description'];

        $insert = "INSERT INTO `job_role`(`job_role`,`c_nm`,`skill`,`description`) VALUES ('$job_role','$c_nm','$skill','$description') ";

        $result = mysqli_query($conn,$insert);

        if($result)
        {
            header("location:admin_job.php?insert_job_msg=Data inserted Successfully.");
        }
        else
        {
            header("location:add_job.php?insert_job_msg=Data not inserted.");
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
    <title> Add Job </title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
    
</head>
<body>
    <div class="admin-job-form-container">
        <center>
            <form action="" method="post" enctype="multipart/form-data">
            <table class="table">
                <thead>
                    <tr>
                        <th colspan='2'>
                        <h1 class="regi-login">Add Job</h1>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th><label>Job Role</label></th>
                        <td>
                            <input class="input" type="text" id="job_role" name="job_role" placeholder="Enter Job Role" required/>
                        </td>
                    </tr>
                    <tr>
                        <th><label>Company Name </label></th>
                        <td>
                        <select class="select" name="c_nm">
                        <option class="option"> SELECT </option>
                    <?php
                        while($row = mysqli_fetch_assoc($result))
                        {
                    ?>

                    <option class="option" value="<?php echo $row['c_nm']; ?>">
                        <?php
                            echo $row['c_nm'];
                        ?>
                    </option>
                    <?php
                        }
                    ?>
                </select>
                            <!-- <input class="input" type="text" name="c_nm" placeholder="Enter Company Name" required/> -->
                        </td>
                    </tr>
                    <tr>
                        <th><label>Skill</label></th>
                        <td> 
                            <textarea name="skill" rows="6" placeholder="Enter Required skill"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <th><label>Description</label></th>
                        <td>
                            <textarea class="job_desc" name="description" rows="8" placeholder="Enter Job Description"></textarea>
                        </td>
                    </tr>
                    <tr>
                        <th colspan="2">
                            <input type="submit" name="submit" value="Add Job" class="input form-btn"> 
                        </th>
                    </tr>
                    <tr>
                        <th colspan="2">
                            <a href="admin_job.php" class="button"> View Job </a> &nbsp&nbsp&nbsp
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
