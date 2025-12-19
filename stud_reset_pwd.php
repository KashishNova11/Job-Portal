<?php
    include "config.php";
    session_start();
    $id=$_GET['MnoprQtPNFS'];
    $message=$home='';
    $_SESSION['id']=$id;
    if($_SESSION['id']=='')
    {
        header('location:stud_forget_pwd.php');
    }
    else 
    {
        if(isset($_POST['submit']))
        {
            $new_pwd=$_POST['new_pwd'];
            $confirm_pwd=$_POST['confirm_pwd'];

            if($new_pwd!==$confirm_pwd)
            {
                $message="<br><div class='alert alert-danger h4'>Password Not Mathed !!!</div>";
            }
            else 
            {
                $id_decode=base64_decode($id);
                $query="UPDATE `register` SET pwd='$new_pwd',cpwd='$confirm_pwd' WHERE id='$id_decode'";
                $result=mysqli_query($conn,$query);
                if($result)
                {
                    // $message="<br><div class='alert alert-success h4'>Reset Password Successfully...</div>";
                    header("location:stud_login.php?reset_msg=Reset Password Successfully...");
                    // $home="<a href='stud_login.php' class='text-decoration-none forget-button'>Login</a>";
                }
                else 
                {
                    $message="<br><div class='alert alert-danger h4'>Failed To Reset Passsword!!!</div>";
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
<div class="pass-form-container">
        <form action="" method="post">
            <h1 class="regi-login">Reser Password</h1>
            <!-- <h4>
                <?php
                if(isset($message))
                {
                    foreach($message as $msg)
                    {
                        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>";
                        echo $msg;
                        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'><span aria-hidden='true'></span></button>";
                    }
                }
                ?>
            </h4> -->
            <?php echo $message; ?>
            <label for="new">New Password :</label>
            <input type="password" class="input" name="new_pwd" id="new" placeholder="Enter New Password">
            <label for="confirm">Confirm Password :</label>
            <input type="password" class="input" name="confirm_pwd" id="confirm" placeholder="Enter Confirm Password">
            <h5 class="change pass">
                <a href="stud_forget_pwd.php">Forget Password ?</a>
                <input type="submit" name="submit" value="Reset Password" class="form-btn" >
                <?php echo $home; ?>
            </h5>
        </form>
    </div>
    <script src="js/bootstrap.bundle.js"></script>  
</body>
</html>