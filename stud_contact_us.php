<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:stud_login.php");
    }
    include "config.php";
    if(isset($_POST['submit']))
    {
        $name=$_POST['name'];
        $email=$_POST['email'];
        $subject=$_POST['subject'];
        $message=$_POST['message'];

        $insert = "INSERT INTO `contact_us`(`name`,`email`,`subject`,`message`) VALUES ('$name','$email','$subject','$message') ";

        $result = mysqli_query($conn,$insert);

        
        if($result)
        {
            header("location:stud_home.php?contact_msg=Your Message has been Send Successfully");
        }
        else 
        {
            header("location:stud_home.php?contact_msg=Your Message Not Send");
        }
    }
    $id=$_SESSION['id'];
    $query="SELECT * FROM register WHERE id='$id'";
    $result=mysqli_query($conn,$query);
    $row=mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">

    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <header>
        <?php
        include("stud_header.php");
    ?>
    </header>
    <div class="form-container">
        <form action="" method="post">
            <h1 class="regi-login">Contact Us</h1><br>
            <input type="text" class="input" name="name" value="<?php echo $row['name'] ?>" readonly/>
            <input type="email" class="input" name="email" value="<?php echo $row['email'] ?>" readonly/>
            <input type="text" class="input" name="subject" placeholder="Enter Subject" required/>
            <textarea class="input" rows="5" name="message" placeholder="Enter Message" required></textarea>
            <p class="contact-btn">
                <input type="submit" name="submit" value="Send Message" class="form-btn">
            </p>
        </form>
    </div>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>