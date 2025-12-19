<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
         header("location:admin_login.php");
    }
    include("config.php");
    $query="SELECT * FROM company";
    $result=mysqli_query($conn,$query);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta 
        charset="UTF-8"
        name="viewport" 
        content="width=device-width, initial-scale=1.0">

    <title>  View Comapany </title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <header class="header">
        <h1> Company Detail </h1>
        <a href="add_com.php"><button> Add Company </button></a>
    </header>
    <main>
        <section class="company-section">
        <?php
            if(isset($_GET['insert_msg']))
            {
        ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <h4 class="h4"> <?php echo $_GET['insert_msg']; ?> </h4>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"></span>
            </button>
        </div>
        <?php
            }
        ?>
        <?php
            if(isset($_GET['update_msg']))
            {
        ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h4 class="h4"> <?php echo $_GET['update_msg']; ?> </h4>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true"></span>
                </button>
            </div>
            
        <?php
            }
        ?>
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
                            <th>Logo</th>
                            <th>Website</th>
                            <th>Profile</th>
                            <th>Job Role</th>
                            <th>Job Location</th>
                            <th>Package</th>
                            <th>Training</th>
                            <th>Join Date</th>
                            <th>Stipend</th>
                            <th>Bond</th>
                            <th>Educational Qualification</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                            $i = 1;  // Counter start from 1
                            while($row = mysqli_fetch_assoc($result))
                            {
                        ?>
                        <tr>        
                        <td><p class="admin-id"> <?php echo $i; ?> </p></td>
                        <td><p class="admin-name"> <?php echo $row['c_nm'] ?> </p></td>
                        <td> 
                            <p class="admin-logo">
                                <img src="<?php echo "img/company/".$row['c_img']; ?>" width="130px" alt="image">
                            </p>
                        </td>
                        <td><p class="admin-website"> <?php echo $row['c_website'] ?> </p></td>
                        <td><p class="admin-profile"> <?php echo $row['c_profile'] ?> </p></td>
                        <td><p class="admin-role"> <?php echo $row['job_role'] ?> </p></td>
                        <td><p class="admin-location"> <?php echo $row['job_location'] ?> </p></td>
                        <td><p class="admin-package"> <?php echo $row['package'] ?> </p></td>
                        <td><p class="admin-training"> <?php echo $row['training'] ?> </p></td>
                        <td><p class="admin-date"> <?php echo $row['join_date'] ?> </p></td>
                        <td><p class="admin-stipend"> <?php echo $row['stipend'] ?> </p></td>
                        <td><p class="admin-bond"> <?php echo $row['bond'] ?> </p></td>
                        <td><p class="admin-edu"> <?php echo $row['edu_quali'] ?> </p></td>
                        <td><p class="admin-edit"><a href="admin_edit.php?id=<?php echo $row['c_id'] ?>" class="btn btn-info">Edit </a></p></td>
                        <td><p class="admin-delete"><a href="admin_delete.php?id=<?php echo $row['c_id'] ?>" onclick="return confirm('Are You sure you want to delete?')"class="btn btn-danger">Delete </a></p></td>                        
                        </tr>
                        <?php
                            $i++; // increment counter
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