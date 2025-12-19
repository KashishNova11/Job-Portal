<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
         header("location:admin_login.php");
    }
    include("config.php");
    $query="SELECT * FROM contact_us";
    $result=mysqli_query($conn,$query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta 
        charset="UTF-8"
        name="viewport" 
        content="width=device-width, initial-scale=1.0">

    <title> Contact Us Detail </title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <header>
    <?php
        if(isset($_GET['contact_delete_msg']))
        {    
    ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <h4 class="h4"> <?php echo $_GET['contact_delete_msg']; ?> </h4>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"></span>
            </button>
        </div>
    <?php
        }
    ?>
    <?php
        include("admin_header.php");
    ?>
    </header>
    <main>
    <?php
        $i=0;
        while($row=mysqli_fetch_assoc($result))
        {
            if($i==0)
            {
        
    ?>
    <div class="feed-form-container">
        <div class="card-1 mb-3">
            <div class="card-header">
                <label for="name" class="feed">Message By:</label>
                <h class="feed"><?php echo $row['name']; ?></h>
            </div>
            <div class="card-body text-dark">
                <p class="card-title">
                    <?php echo $row['email']; ?>
                </p>
                <p class="card-text">
                    <?php echo $row['subject']; ?><br>
                    <?php echo $row['message']; ?>
                </p>
                <a href="admin_contact_delete.php?id=<?php echo $row['con_id'] ?>" onclick="return confirm('Are You sure you want to delete?')"class="btn btn-danger">Delete </a>
            </div>
        </div>
    </div>
    <?php
            }
            else
            {
    ?>
    <div class="feed-form-container">
        <div class="card-1 mb-3">
            <div class="card-header">
                <label for="name" class="feed">Message By:</label>
                <h class="feed"><?php echo $row['name']; ?></h>
            </div>
            <div class="card-body text-dark">
                <p class="card-title">
                    <?php echo $row['email']; ?>
                </p>
                <p class="card-text">
                    <?php echo $row['subject']; ?><br>
                    <?php echo $row['message']; ?>
                </p>
                <a href="admin_contact_delete.php?id=<?php echo $row['con_id'] ?>" onclick="return confirm('Are You sure you want to delete?')"class="btn btn-danger">Delete </a>
            </div>
        </div>
    </div>
    <?php
            }
            $i++;
        }
    ?>
    </main>
    
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>