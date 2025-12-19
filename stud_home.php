<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:stud_login.php");
    }
    include ("config.php");
    $query="SELECT * FROM register";
    $result=mysqli_query($conn,$query);
    $row=mysqli_fetch_array($result);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta 
        charset="UTF-8"
        name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <title> Simply Hired </title>

    <link rel="stylesheet" href="css/bootstrap.css">

</head>
<body>
    <header>
    <?php
            if(isset($_GET['contact_msg']))
            {
            
    ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <h4 class="h4"> <?php echo $_GET['contact_msg']; ?> </h4>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"></span>
            </button>
        </div>
    <?php
            }
    ?>
    <?php
            if(isset($_GET['feedback_msg']))
            {
            
    ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <h4 class="h4"> <?php echo $_GET['feedback_msg']; ?> </h4>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"></span>
            </button>
        </div>
    <?php
            }
    ?>
    <?php
        include("stud_header.php");
    ?>
    </header>
      <!-- slider -->
    <section>
    
        <div id="image" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#image" data-bs-slide-to="0"  class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#image" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#image" data-bs-slide-to="2"  aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="img/carousel/1.jpg" class="d-block w-100" alt="First">
                    <div class="carousel-caption d-none d-md-block"> </div>
                </div>
                <div class="carousel-item">
                    <img src="img/carousel/2.jpg" class="d-block w-100" alt="Second">
                    <div class="carousel-caption d-none d-md-block"> </div>
                </div>
                <div class="carousel-item">
                    <img src="img/carousel/3.jpg" class="d-block w-100" alt="Third"> 
                    <div class="carousel-caption d-none d-md-block"></div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#image" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#image" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>
    <main>
        <!-- about us -->
        <section>
            <div class="container">
                <div class="text-center">
                    <h2>About us</h2>
                        <p class="lead">
                            Job degrees in this field may be available job of philosophy. job of Business Administration or job of Management degrees. concentration options at the Student level include computer science, information technology, management information system or network management. the program conclude with the presentation and defence of dissertation based on original research.
                        </p>
                </div>
            </div>
        </section>
        <!-- company -->
        <?php 
            $query="SELECT * FROM company WHERE c_id<=3";
            $result=mysqli_query($conn,$query);
        ?>
        <section class="section-background">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="section-title text-center">
                           <h2>Company</h2><br>
                        </div>
                     </div>     
                </div>
            </div>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                    $i = 0;
                    while($row=mysqli_fetch_assoc($result))
                    {
                        if($i==0)
                        {
                ?>
                    <div class="col">
                        <div class="card">
                        <img src="<?php echo "img/company/".$row['c_img']; ?>" alt="image">
                            <div class="card-body">
                                <h3 class="card-title"> <?php echo $row['c_nm'] ?> </h3>
                                <p class="card-text">
                                    <img src="img/icon/location.png" alt="location">
                                    <?php echo $row['job_location'] ?>&nbsp(<a href="offline.php" class="map" target="_blank"> View On Map</a>) <br>
                                    <img src="img/icon/website1.png" alt="website">
                                    <a href="offline.php" class="site" target="_blank"><?php echo $row['c_website'] ?> </a>
                                    <br>
                                </p>
                                <a href="stud_company.php" class="btn"> Details </a>
                            </div>
                        </div>
                    </div>
                <?php
                    }
                    else
                    {
                ?>
                    <div class="col">
                        <div class="card">
                        <img src="<?php echo "img/company/".$row['c_img']; ?>" alt="image">
                            <div class="card-body">
                                <h3 class="card-title"> <?php echo $row['c_nm'] ?> </h3>
                                <p class="card-text">
                                    <img src="img/icon/location.png" alt="location">
                                    <?php echo $row['job_location'] ?>&nbsp(<a href="offline.php" class="map" target="_blank"> View On Map</a>) <br>
                                    <img src="img/icon/website1.png" alt="website">
                                    <a href="offline.php" class="site" target="_blank"><?php echo $row['c_website'] ?> </a>
                                    <br>
                                </p>
                                <a href="stud_company.php" class="btn"> Details </a>
                            </div>
                        </div>
                    </div>
                <?php
                        }
                        $i++;
                    }
                ?>
            </div>
        </section>
    </main>
    <?php
        include("stud_footer.php");
    ?>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>