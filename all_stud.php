<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
         header("location:admin_login.php");
    }
    include("config.php");
    $query="SELECT * FROM register";
    $result=mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta 
        charset="UTF-8"
        name="viewport" 
        content="width=device-width, initial-scale=1.0">

    <title> Student List </title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <header class="header">
        <h1> Registered Students </h1>
        <a href="admin_home.php"><button> Back To Home </button></a>
    </header>
    <main>
        <section class="company-section">
        <?php
            if(isset($_GET['delete_msg']))
            {
        ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h4 class="h4"> <?php echo $_GET['delete_msg']; ?> </h4>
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
                            <th>Email</th>
                            <th>Contact No. </th>
                            <th>Address</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Country</th>
                            <th>Birthdate</th>
                            <th>Image</th>
                            <th>Qualification</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    <?php
                        $i = 1;
                        while($row=mysqli_fetch_assoc($result))
                        {

                    ?>
                        <tr>
                        <td><p class="admin-id"> <?php echo $i; ?> </p></td>
                        <td><p class="admin-sname"> <?php echo $row['name'] ?> </p></td>
                        <td><p class="admin-email"> <?php echo $row['email'] ?> </p></td>
                        <td><p class="admin-cno"> <?php echo $row['cno'] ?> </p></td>
                        <td><p class="admin-address"> <?php echo $row['address'] ?> </p></td>
                        <td><p class="admin-city"> <?php echo $row['city'] ?> </p></td>
                        <td><p class="admin-state"> <?php echo $row['state'] ?> </p></td>
                        <td><p class="admin-country"> <?php echo $row['country'] ?> </p></td>
                        <td><p class="admin-sdate"> <?php echo $row['bdate'] ?> </p></td>
                        <td> 
                            <p class="admin-logo">
                                <img src="<?php echo "img/profile/".$row['image']; ?>" width="130px" alt="image">
                            </p>
                        </td>
                        <td><p class="admin-quali"> <?php echo $row['qualification'] ?> </p></td>
                        <td><p class="admin-delete"><a href="admin_delete_stud.php?id=<?php echo $row['id'] ?>" onclick="return confirm('Are You sure you want to delete?')"class="btn btn-danger"> Delete </a></p></td>                        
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