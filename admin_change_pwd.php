<?php
    session_start();
    include("config.php");
    $id=$_SESSION['id'];
    if(!isset($id))
    {
        header("location:admin_login.php");
    }
    $query="SELECT * FROM `admin` WHERE admin_id='$id'";
    $result=mysqli_query($conn,$query);
    $row=mysqli_fetch_array($result);

    if(isset($_POST['submit']))
    {
        $old_pwd=$_POST['old_pwd'];
        $prev_pwd=$_POST['prev_pwd'];
        $new_pwd=$_POST['new_pwd'];
        $confirm_pwd=$_POST['confirm_pwd'];

        if(!empty($prev_pwd)||!empty($new_pwd)||!empty($confirm_pwd))
        {
            if($prev_pwd!=$old_pwd)
            {
                $message[]="Old Password Not Matched";
            }
            elseif($new_pwd==$old_pwd)
            {
                $message[]="New Password is same as Previous Password";
            }
            elseif($new_pwd!=$confirm_pwd)
            {
                $message[]="Confirm Password Not Matched";
            }
            else 
            {
                $query="UPDATE `admin` SET pwd='$new_pwd', cpwd='$confirm_pwd' WHERE admin_id='$id'";
                $result=mysqli_query($conn,$query);
                header("location:admin_login.php");
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
</head>
<body>
    <main>
    <div class="pass-form-container">
        <form action="" method="post">
            <h1 class="regi-login">Change Password</h1>
            <h4>
                <?php
                if(isset($message))
                {
                    foreach($message as $msg)
                    {
                        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>";
                        echo $msg;
                        echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'><span aria-hidden='true'></span></button>";
                    }
                }
                ?>
            </h4>
            <input type="hidden" name="old_pwd" value="<?php echo $row['pwd'];?>">
            <label for="old">Previous Password :</label>
            <input type="password" class="input" name="prev_pwd" id="old" placeholder="Enter Previous Password">
            <label for="new">New Password :</label>
            <input type="password" class="input" name="new_pwd" id="new" placeholder="Enter New Password">
            <label for="confirm">Confirm Password :</label>
            <input type="password" class="input" name="confirm_pwd" id="confirm" placeholder="Enter Confirm Password">
            <h5 class="change pass">
            <a href="admin_forget_pwd.php">Forget Password ?</a>
                <input type="submit" name="submit" class="form-btn" >
            </h5>
        </form>
    </div>
    </main>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>

