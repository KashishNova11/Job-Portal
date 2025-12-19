<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
         header("location:admin_login.php");
    }
    include("config.php");
    $query="SELECT * FROM job_role";
    $result=mysqli_query($conn,$query);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta 
        charset="UTF-8"
        name="viewport" 
        content="width=device-width, initial-scale=1.0">

    <title>  View Jobs </title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <header class="header">
        <h1> Job Detail </h1>
        <a href="add_job.php"><button> Add Job </button></a>
    </header>
    <main>
        <section class="company-section">
        <?php
            if(isset($_GET['insert_job_msg']))
            {
        ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
            <h4 class="h4"> <?php echo $_GET['insert_job_msg']; ?> </h4>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"></span>
            </button>
        </div>
                
        <?php
            }
        ?>
        <?php
            if(isset($_GET['update_job_msg']))
            {
        ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <h4 class="h4"> <?php echo $_GET['update_job_msg']; ?> </h4>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"></span>
            </button>
        </div>

        <?php
            }
        ?>
        <?php
            if(isset($_GET['delete_job_msg']))
            {
        ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h4 class="h4"> <?php echo $_GET['delete_job_msg']; ?> </h4>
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
                            <th>Job Role</th>
                            <th>Company Name</th>
                            <th>Skill</th>
                            <th>Description</th>
                            <th>Edit</th>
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
                        <td><p class="admin-role"> <?php echo $row['job_role'] ?> </p></td>
                        <td><p class="admin-nm"> <?php echo $row['c_nm'] ?> </p></td>
                        <td><p class="admin-skill"> <?php echo $row['skill'] ?> </p></td>
                        <td><p class="admin-desc"> <?php echo $row['description'] ?> </p></td>
                        <td><p class="admin-edit"><a href="admin_job_edit.php?id=<?php echo $row['job_id'] ?>" class="btn btn-info">Edit </a></p></td>
                        <td><p class="admin-delete"><a href="admin_job_delete.php?id=<?php echo $row['job_id'] ?>" onclick="return confirm('Are You sure you want to delete?')"class="btn btn-danger">Delete </a></p></td>                        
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