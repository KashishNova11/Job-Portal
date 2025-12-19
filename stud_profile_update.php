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

    if(isset($_POST['submit']))
    {
        $name=$_POST['name'];
        $email=$_POST['email'];
        $cno=$_POST['cno'];
        $city=$_POST['city'];
        $state=$_POST['state'];
        $country=$_POST['country'];
        $address=$_POST['address'];
        $bdate=$_POST['bdate'];
        // $old_image=$_POST['old_image'];
        $image=$_FILES['image']['name'];
        $qualification=$_POST['qualification'];

        if(!empty($image))
        {
            $update="UPDATE `register` SET `name`='$name',`email`='$email',`cno`='$cno',`city`='$city',`state`='$state',`country`='$country',`address`='$address',`bdate`='$bdate',`image`='$image',`qualification`='$qualification' WHERE `id`='$id'";

            $result=mysqli_query($conn,$update);
            
            if($result)
            {
                $old_image=$_POST['old_image'];
                move_uploaded_file($_FILES['image']['tmp_name'],"img/profile/".$_FILES['image']['name']);
                unlink("img/profile/".$old_image);
                header("location:stud_profile_update.php?image_msg=Profile Updated Successfully...");
            }
        }
        else if(empty($image))
        {
            $old_image=$_POST['old_image'];
            $update="UPDATE `register` SET `name`='$name',`email`='$email',`cno`='$cno',`city`='$city',`state`='$state',`country`='$country',`address`='$address',`bdate`='$bdate',`image`='$old_image',`qualification`='$qualification' WHERE `id`='$id'";
            $result=mysqli_query($conn,$update);

            if($result)
            {
                header("location:stud_profile_update.php?image_msg=Profile Updated Successfully...");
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
            <div class="stud-profile-form-container">
                <form action="" method="post" enctype="multipart/form-data">
                    <img src="img/profile/<?=$row['image'];?>" width="200px" heigth="200px" class="rounded-circle" alt="">
                    <div class="flex">
                        <div class="inputbox">
                            <span>Username : </span>
                            <input class="input" type="text" name="name" value="<?=$row['name'];?>" placeholder="Enter Your Name" required>
                            
                            <span>Email : </span>
                            <input class="input" type="email" name="email" value="<?=$row['email'];?>" placeholder="Enter Your Email" required>
                            
                            <span>Contact No. : </span>
                            <input class="input" type="tel" name="cno" maxlength="10" onkeypress="return event.charCode>=48 && event.charCode<=57" value="<?=$row['cno'];?>" placeholder="Enter Contact No." required>

                            <span>Address : </span>
                            <input class="input" type="text" name="address" value="<?=$row['address'];?>" placeholder="Enter Your Address" required>

                            <span>City : </span>
                            <input class="input" type="text" name="city" value="<?=$row['city'];?>" placeholder="Enter City Name" required>
                            
                        </div>
                        <div class="inputbox">
                            
                        <span>State : </span>
                            <input class="input" type="text" name="state" value="<?=$row['state'];?>" placeholder="Enter State Name" required>

                            <span>Country : </span>
                            <input class="input" type="text" name="country" value="<?=$row['country'];?>" placeholder="Enter Country Name" required>
                            
                            <span>Birthdate : </span>
                            <input class="input" type="date" name="bdate" value="<?=$row['bdate'];?>" placeholder="Enter Your Birthdate" required>

                            <span class="span"> Photo : </span> 
                            <input type="hidden" name="old_image" value="<?=$row['image'];?>">
                            <input type="file" class="input" name="image" accept="image/*"/>  
                                                        
                            <span>Qualification : </span>
                            <input class="input" type="text" name="qualification" value="<?=$row['qualification'];?>" placeholder="Enter Qualification" required>

                        </div>  
                    </div>
                    <div class="flex-btn"><br>
                        <input type="submit" value="Update Profile" name="submit" class="submit-button">
                        <a href="stud_profile.php" class="back-button">Go Back</a>
                    </div>
                </form>
            </div>
        </section>
    </main>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>