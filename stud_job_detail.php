<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:stud_login.php");
    }
    include("config.php");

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
        }
    }

    
    $query="SELECT * FROM `job_role` WHERE c_id='$id'";
    $result=mysqli_query($conn,$query);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Description</title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">

</head>
<body>
    <header class="header">
        <h1> Job Description </h1>
        <a href="stud_company.php"><button> Company </button></a>
    </header>
    <main>
        <section class="company-section">
            <div class="row mt-5">
                    <h4 class="h4"> <?php echo $row['c_nm'] ?> </h4>
                    <table class="table">
                        <thead>
                            <tr>
                                <th><p class="job_nm">Job Name</p></th>
                                <th><p class="skill">Skill</p></th>
                                <th><p class="desc">Description</p></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <?php
                                    while($row=mysqli_fetch_assoc($result))
                                    {

                                ?>
                                <td><?php echo $row['job_role'] ?></td>
                                <td><?php echo $row['skill'] ?></td>
                                <td><?php echo $row['description'] ?></td>
                            </tr>
                            <?php

                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
    <?php
        include ('stud_footer.php');
    ?>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>