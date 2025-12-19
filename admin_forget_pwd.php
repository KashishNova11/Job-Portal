<?php
    include "config.php";
    session_start();
    $message=$link='';
    if(isset($_POST['submit']))
    {
        $email=$_POST['email'];
        $query="SELECT * FROM `admin` WHERE email='$email'";
        $result=mysqli_query($conn,$query);
        $count=mysqli_num_rows($result);
        if($count>0)
        {
            while($row=mysqli_fetch_assoc($result))
            {
                $id=$row['admin_id'];
                $id_encode=base64_encode($id);
                $link="<a href='admin_reset_pwd.php?MnoprQtPNFS=$id_encode' class='text-decoration-none'><button class='forget-button'>Receive Mail</button></a>";
            }
        }
        else 
        {
            $message="<br><div class='alert alert-danger h4'> Invalid Email !!!</div>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forget Password</title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <main>
    <div class="form-container">
        <form action="" method="post">
            <h1 class="regi-login">Forget Password</h1>
            <?php echo $message; ?>
            <label for="email"> Email : </label>
            <input class="input" type="email" id="email" name="email" placeholder="Enter Your Email" required/>
            <h5 class="change pass">
                <input type="submit" name="submit" class="form-btn" >
                <?php echo $link;?>
            </h5>
            
        </form>
    </div>
    </main>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>