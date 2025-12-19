<?php
    include "config.php";
    if(isset($_POST['submit']))
    {
        $email = $_POST['email'];
        $pwd = $_POST['pwd'];
        $sql = "SELECT * FROM `register` WHERE `email`='$email' AND `pwd`='$pwd' ";
        $result = mysqli_query($conn,$sql);
        $row = mysqli_fetch_assoc($result);
        $count = mysqli_num_rows($result);

        if($count > 0)
        {
            session_start();
            $_SESSION['id']=$row['id'];
            header("location:stud_home.php");
        }
        else
        {
            echo "<script> alert ('Check Your Username & Password'); </script>";
        }
    }
    // $query="SELECT * FROM register";
    // $result=mysqli_query($conn,$query);
    // $row=mysqli_fetch_array($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" 
    name="viewport" 
    content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <title> Student LogIn Form </title>

    <link rel="stylesheet" href="css/bootstrap.css">
    
</head>
<body>
    <div class="form-container">
        <form action="" method="post">
            <h1 class="regi-login">Student LogIn Form</h1><br>
            <?php 
                if(isset($_GET['reset_msg']))
                {    
            ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <h4 class="h4"> <?php echo $_GET['reset_msg']; ?> </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"></span>
                    </button>
                </div>
            <?php
                }
            ?>
            <label for="email"> Email : </label>
            <input class="input" type="email" id="email" name="email" placeholder="Enter Your Email" required/>
            <label for="pwd"> Password : </label>
            <input class="input" type="password" id="pwd" name="pwd" placeholder="Enter Password" required/>
            <input type="submit" name="submit" value="Log In" class="input form-btn">
            <h5 class="pass">
                <a href="stud_forget_pwd.php">Forget Password ?</a>
            </h5>
            <p>Don't have an account? <a href="register.php">Register Now</a></p>
        </form>
    </div>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>