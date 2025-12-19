<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:stud_login.php");
    }
    include ("config.php");
    $id=$_GET['id'];
    $sql="SELECT * FROM company WHERE c_id='$id'";
    $result=mysqli_query($conn,$sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta 
        charset="UTF-8"
        name="viewport" 
        content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">

    <title> Comapany Details </title>

    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <header class="header">
        <h1> Company Detail </h1>
        <a href="stud_company.php"><button> View Company </button></a>
    </header>
   <main>
        <section class="company-section">
            <div class="text-center">
            <?php
                while($row=mysqli_fetch_assoc($result))
                {
            ?>
                <img src="<?php echo "img/company/".$row['c_img']; ?>" width="450px" height="250px" alt="Image">
                    <center>
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col"> Name </th>
                                <th scope="col">Website</th>
                                <th scope="col">Profile</th>
                                <th scope="col">Job Role</th>
                                <th scope="col">Job Location</th>
                                <th scope="col">Package</th>
                                <th scope="col">Training</th>
                                <th scope="col">Join Date</th>
                                <th scope="col">Stipend</th>
                                <th scope="col">Bond</th>
                                <th scope="col">Educational Qualification</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><p class="stud-name"> <?php echo $row['c_nm'] ?> </p></td>
                                <td><p class="stud-website"> <?php echo $row['c_website'] ?> </p></td>
                                <td><p class="stud-profile"> <?php echo $row['c_profile'] ?> </p></td>
                                <td><p class="stud-role"> <?php echo $row['job_role'] ?> </p></td>
                                <td><p class="stud-location"> <?php echo $row['job_location'] ?> </p></td>
                                <td><p class="stud-package"> <?php echo $row['package'] ?> </p></td>
                                <td><p class="stud-training"> <?php echo $row['training'] ?> </p></td>
                                <td><p class="stud-date"> <?php echo $row['join_date'] ?> </p></td>
                                <td><p class="stud-stipend"> <?php echo $row['stipend'] ?> </p></td>
                                <td><p class="stud-stud-bond"> <?php echo $row['bond'] ?> </p></td>
                                <td><p class="stud-edu"> <?php echo $row['edu_quali'] ?> </p></td>
                            </tr>
                            <tr>
                                <th colspan="11" class="th">
                                    <a href="stud_job_application.php?id=<?php echo $row['c_id'] ?>"><button class="button">Apply</button></a>
                                    <a href="stud_job_detail.php?id=<?php echo $row['c_id'] ?>"><button class="button">View Job Detail</button></a>
                                </th>
                            </tr>
            <?php
                }
            ?>
                        </tbody>
                    </table>
                    </cenetr>
                </form>
            </div>
        </section>
    </main>
    <?php
        include ('stud_footer.php');
    ?>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>