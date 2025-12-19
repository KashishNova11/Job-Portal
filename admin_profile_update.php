<?php
    session_start();
    include ("config.php");
    $id=$_SESSION['id'];
    if(!isset($id))
    {
        header("location:admin_login.php");
    }
    $query="SELECT * FROM `admin` WHERE admin_id='$id'";
    $result=mysqli_query($conn,$query);
    $row=mysqli_fetch_assoc($result);

    if(isset($_POST['submit']))
    {
        $name=$_POST['name'];
        $email=$_POST['email'];
        $cno=$_POST['cno'];
        $image=$_FILES['image']['name'];

        if(!empty($image))
        {
            $update="UPDATE `admin` SET `name`='$name',`email`='$email',`cno`='$cno',`image`='$image' WHERE `admin_id`='$id'";

            $result=mysqli_query($conn,$update);
            
            if($result)
            {
                $old_image=$_POST['old_image'];
                move_uploaded_file($_FILES['image']['tmp_name'],"img/profile/".$_FILES['image']['name']);
                unlink("img/profile/".$old_image);
                header("location:admin_profile_update.php?image_msg=Update Profile");
            }
        }
        else if(empty($image))
        {
            $old_image=$_POST['old_image'];
            $update="UPDATE `admin` SET `name`='$name',`email`='$email',`cno`='$cno',`image`='$old_image' WHERE `admin_id`='$id'";
            $result=mysqli_query($conn,$update);

            if($result)
            {
                header("location:admin_profile_update.php?image_msg=Update Profile");
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Update Profile</title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">

    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <header>
    <?php
        if(isset($_GET['image_msg']))
        {    
    ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <h4 class="h4"> <?php echo $_GET['image_msg']; ?> </h4>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"></span>
            </button>
        </div>
    <?php
        }
    ?>
    </header>
    <main>
        <section>
            <div class="admin-profile-form-container">
                <form action="" method="post" enctype="multipart/form-data">
                    <img src="img/profile/<?=$row['image'];?>" width="200px" heigth="200px" class="rounded-circle" alt="">
                        <div class="inputbox">
                            <span>Username : </span>
                            <input class="input" type="text" name="name" value="<?=$row['name'];?>" placeholder="Enter Your Name" required>
                            
                            <span>Email : </span>
                            <input class="input" type="email" name="email" value="<?=$row['email'];?>" placeholder="Enter Your Email" required>
                            
                            <span>Contact No. : </span>
                            <input class="input" type="tel" name="cno" maxlength="10" onkeypress="return event.charCode>=48 && event.charCode<=57" value="<?=$row['cno'];?>" placeholder="Enter Contact No." required>

                            <span class="span"> Photo : </span> 
                            <input type="hidden" name="old_image" value="<?=$row['image'];?>">
                            <input type="file" class="input" name="image" accept="image/*"/>  
                    </div>
                    <div class="flex-btn"><br>
                        <input type="submit" value="Update Profile" name="submit" class="submit-button">
                        <a href="admin_profile.php" class="back-button">Go Back</a>
                    </div>
                </form>
            </div>
        </section>
    </main>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>