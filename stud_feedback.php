<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:stud_login.php");
    }
    include "config.php";
    $query="SELECT * FROM `feedback`";
    $result=mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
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
                                <a class="btn-feedback" href="stud_feedback_form.php">Your Feedback</a>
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
    <main>
    <?php
        $i=0;
        while($row=mysqli_fetch_assoc($result))
        {
            if($i==0)
            {
        
    ?>
    <div class="feed-form-container">
        <div class="card-1 mb-3">
            <div class="card-header">
                <label for="name" class="feed">Feedback By:</label>
                <h class="feed"><?php echo $row['name']; ?></h>
            </div>
            <div class="card-body text-dark">
                <p class="card-title">
                    <?php echo $row['email']; ?>
                </p>
                <p class="card-text">
                    <?php echo $row['feedback']; ?>
                </p>
            </div>
        </div>
    </div>
    <?php
            }
            else
            {
    ?>
    <div class="feed-form-container">
        <div class="card-1 mb-3">
            <div class="card-header">
                <label for="name" class="feed">Feedback By:</label>
                <h class="feed"><?php echo $row['name']; ?></h>
            </div>
            <div class="card-body text-dark">
                <p class="card-title">
                    <?php echo $row['email']; ?>
                </p>
                <p class="card-text">
                    <?php echo $row['feedback']; ?>
                </p>
            </div>
        </div>
    </div>
    <?php
            }
            $i++;
        }
    ?>
    </main>
    <script src="js/bootstrap.bundle.js"></script>   
</body>
</html>