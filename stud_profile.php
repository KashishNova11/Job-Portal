<?php
    session_start();
    include ("config.php");
    $id=$_SESSION['id'];
    if(!isset($id))
    {
        header("location:stud_login.php");
    }
    $query="SELECT * FROM register WHERE id='$id'";
    $result=mysqli_query($conn,$query);
    $row=mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <header>
    <?php
        include("stud_header.php");
    ?>
    </header>
    <main>
        <section>
            <div class="stud-form-container">
                <form action="" method="post" enctype="multipart/form-data">
                    <img src="img/profile/<?=$row['image'];?>" width="200px" heigth="200px" class="rounded-circle" alt="Image"><br>
                    <h3 ><?=$row['name']; ?></h3>
                    <h5 class="change">
                        <a href="stud_profile_update.php" class="update-button"> Update Profile </a><br>
                        <a href="stud_change_pwd.php" class="update-button"> Change Password </a><br>
                    </h5>
                    <a href="logout.php" class="logout-button"> Logout </a>
                </form>
            </div>
        </section>
    </main>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>