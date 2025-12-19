<?php 
    session_start();
    include "config.php";
    if(isset($_POST['submit']))
    {
        $name=$_POST['name'];
        $email=$_POST['email'];
        $pwd=$_POST['pwd'];
        $cpwd=$_POST['cpwd'];
        $cno=$_POST['cno'];
        $city=$_POST['city'];
        $state=$_POST['state'];
        $country=$_POST['country'];
        $address=$_POST['address'];
        $bdate=$_POST['bdate'];
        $image=$_FILES['image']['name'];
        $qualification=$_POST['qualification'];

        if(file_exists("img/profile/".$_FILES['image']['name']))
        {
            $filename=$_FILES['image']['name'];
            $_SESSION['status']="Already Registered".$filename;
        }
        else
        {
            $insert = "INSERT INTO `register`(`name`,`email`,`pwd`,`cpwd`,`cno`,`city`,`state`,`country`,`address`,`bdate`,`image`,`qualification`) VALUES ('$name','$email','$pwd','$cpwd','$cno','$city','$state','$country','$address','$bdate','$image','$qualification') ";

            $result = mysqli_query($conn,$insert);


            if($result)
            {
                move_uploaded_file($_FILES['image']['tmp_name'],"img/profile/".$_FILES['image']['name']);
                header("location:stud_login.php");
            }
            else
            {
                header("location:home.php");
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" 
        name="viewport" 
        content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <title> Registration Form </title>

    <link rel="stylesheet" href="css/bootstrap.css">
    
</head>
<body>
    <div class="form-container">
        <form action="" method="post" enctype="multipart/form-data">
        <?php
            if(isset($_SESSION['status']) && $_SESSION != '')
            {
                
        ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Hey!</strong> <?php echo $_SESSION['status']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true"></span>
                </button>
            </div>
        <?php

                unset($_SESSION['status']);
            }
        ?>
            <h1 class="regi-login">Register Form</h1>
            <label for="name"> Name : </label> 
            <input class="input" type="text" id="name" name="name" placeholder="Enter Your Name" required/>
            <label for="email"> Email : </label> 
            <input class="input" type="email" id="email" name="email" placeholder="Enter Your Email" required/>
            <label for="pwd"> Password : </label> 
            <input class="input" type="password" id="pwd" name="pwd" placeholder="Enter Password" required/>
            <label for="cpwd"> Confirm Password : </label> 
            <input class="input" type="password" id="cpwd" name="cpwd" placeholder="Confirm Password" required/>
            <label for="cno"> Contact No : </label> 
            <input class="input" type="tel" id="cno" name="cno" maxlength="10" onkeypress="return event.charCode>=48 && event.charCode<=57" placeholder="Enter Contact No" required/>
            <label for="address"> Address: </label> 
            <input class="input" type="textarea" id="address" name="address" placeholder="Enter Your Address" required/>
            <label for="city"> City : </label>
            <input class="input" type="text" id="city" name="city" placeholder="Enter City Name" />
            <label for="state"> State : </label> 
            <input class="input" type="text" id="state" name="state" placeholder="Enter State Name" />
            <label for="country"> Country : </label> 
            <input class="input" type="text" id="country" name="country" placeholder="Enter Country Name" required/>
            <label for="birthdate"> Birth Date : </label> 
            <input class="input" type="date" id="birthdate" name="bdate" placeholder="Enter Your Birthdate" />
            <label for="image"> Photo : </label> 
            <input class="input" type="file" id="image" name="image" accept="image/*"/>
            <label for="qualification"> Qualification : </label> 
            <input class="input" type="text" id="qualification" name="qualification" placeholder="Enter Qualification" required/>
            <input type="submit" name="submit" value="Register" class="input form-btn">
            <p>Already have an account? <a href="stud_login.php">LogIn Now</a></p>
        </form>
    </div>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>
