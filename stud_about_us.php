<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:stud_login.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" 
    name="viewport" 
    content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <title> About Us </title>

    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <header>
        <?php
        include("stud_header.php");
    ?>
    </header>
    <main>
    <section>
          <div class="container">
               <div class="text-center">
                    <h1>About Us</h1>
                    <br>
                    <p class="lead">
                        Job degrees in this field may be available job of philosophy. job of Business Administration or job of Management degrees. concentration options at the Student level include computer science, information technology, management information system or network management. the program conclude with the presentation and defence of dissertation based on original research.
                        <!-- The Placement Management System is a comprehensive online platform designed to streamline and optimize the campus recruitment process for students. Placement Management System aims to bridge the gap between talented graduates and potential employers, fostering a seamless and efficient recruitment experience. -->
                    </p>
               </div>
          </div>
     </section>
     <section class="section-background">
          <div class="container">
               <div class="row">
                    <div class="col-md-offset-1 col-md-4 col-xs-12 pull-right">
                         <img src="img/about/4.jpg" class="img-thumbnail rounded-circle" alt="about us image">
                    </div>

                    <div class="col-md-7 col-xs-12">
                        <div class="about-info">
                            <h3><br>Our Mission:<br><br></h3>
                            <p class="lead">
                                To provide a seamless and efficient platform for placement activities.<br>
                                To enhance student employability through career guidance and skill development workshops.<br>
                                To facilitate a transparent and mutually beneficial interaction between students and companies.<br>
                                To establish our college as a preferred recruitment partner for leading organizations.<br>
                            </p>
                        </div>
                    </div>
               </div>
          </div><br><br>
     </section>
     <section id="values">
          <div class="container">
               <div class="row">
                    <div class="col-md-4 col-xs-12">
                         <img src="img/about/5.jpg" class="img-thumbnaill rounded-circle" alt="">
                    </div>

                    <div class="col-md-offset-1 col-md-7 col-xs-12">
                        <div class="about-info">
                            <h3><br>Our Core Values:<br><br></h3>
                            <p class="lead">
                                <b>Transparency:</b>
                                    We believe in open communication and providing clearinformation to all stakeholders.<br>
                                <b>Efficiency:</b>
                                    We strive to streamline processes and optimize resources for maximum impact.<br>
                                <b>Inclusivity:</b>
                                    We are committed to providing equal opportunities for all students, regardless of their background or academic discipline.<br>
                                <b>Innovation:</b>
                                    We continuously seek new ways to improve the platform and enhance the user experience.<br>
                                <b>Collaboration:</b>
                                    We believe in building strong partnerships with students, companies, and the college community.<br>
                            </p>
                        </div>
                    </div>
               </div>
          </div>
     </section>
    </main>
    <?php
        include("stud_footer.php");
    ?>
    <script src="js/bootstrap.bundle.js"></script>     
</body>
</html>
