<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:admin_login.php");
    }
    include("config.php");
    $query="SELECT * FROM `job_applied`";
    $result=mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applied Company</title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">

</head>
<body>
    <header class="header">
        <h1> Applied Students </h1>
        <a href="admin_home.php"><button> Back To Home </button></a>
    </header>
    <main>
        <section class="company-section">
        <?php
            if(isset($_GET['applied_delete_msg']))
            {
        ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h4 class="h4"> <?php echo $_GET['applied_delete_msg']; ?> </h4>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"></span>
                </button>
            </div>
                
        <?php
            }
        ?>
            <div class="row mt-5">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Name </th>
                            <th>Gender</th>
                            <th>Contact No</th>
                            <th>Email</th>
                            <th>Image</th>
                            <th>Address</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Country</th>
                            <th>Company Name</th>
                            <th>Job Role</th>
                            <th>Delete</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <?php
                                $i = 1;
                                while($row=mysqli_fetch_assoc($result))
                                {

                            ?>
                        <td> <?php echo $i; ?> </td>
                        <td> <?php echo $row['name'] ?> </td>
                        <td> <?php echo $row['gender'] ?> </td>
                        <td><?php echo $row['cno'] ?> </td>
                        <td> <?php echo $row['email'] ?> </td>
                        <td> 
                            <img src="<?php echo "img/applied/".$row['image']; ?>" width="120px" alt="image">
                            
                        </td>
                        <td><?php echo $row['address'] ?> </td>
                        <td><?php echo $row['city'] ?> </td>
                        <td><?php echo $row['state'] ?> </td>
                        <td><?php echo $row['country'] ?> </td>
                        <td><?php echo $row['c_nm'] ?> </td>
                        <td><?php echo $row['job_role'] ?> </td>
                        <td><a href="applied_delete.php?id=<?php echo $row['applied_id'] ?>" onclick="return confirm('Are You sure you want to delete?')"class="btn btn-danger">Delete </a></td>
                        </tr>
                            <?php
                                $i++;
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
    <?php
        include("admin_footer.php");
    ?>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>