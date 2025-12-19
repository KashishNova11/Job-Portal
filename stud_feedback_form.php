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
        $feedback=$_POST['feedback'];

        $insert = "INSERT INTO `feedback`(`name`,`email`,`feedback`) VALUES ('$name','$email','$feedback') ";

        $result = mysqli_query($conn,$insert);

        
        if($result)
        {
            header("location:stud_home.php?feedback_msg=Your feedback has been Send Successfully");
        }
        else 
        {
            header("location:stud_home.php?feedback_msg=Your feedback Not Send");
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
    <title>Feedback</title>
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">

    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <header>
        <section>
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">Feedback</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"><img src="img/icon/menu.png"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbar">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                                <a class="btn-feedback" aria-current="page" href="#">Your Feedback</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn-feedback" href="stud_home.php">Back</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </section>
    </header>
    <div class="form-container">
        <form action="" method="post">
            <h1 class="regi-login">Feedback</h1><br>
            <input type="text" class="input" name="name" value="<?php echo $row['name'] ?>" readonly required/>
            <input type="email" class="input" name="email" value="<?php echo $row['email'] ?>" readonly required/>
            <textarea class="input" rows="5" name="feedback" placeholder="Write Your Feedback" required></textarea>
            <p class="contact-btn">
                <input type="submit" name="submit" value="Send Feedback" class="form-btn">

            </p>
        </form>
    </div>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>