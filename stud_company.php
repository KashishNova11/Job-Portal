<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:stud_login.php");
    }
    include("config.php");
    $query="SELECT * FROM company";
    $result=mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta 
        charset="UTF-8"
        name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="x-icon" href="img/icon/simplyhired.png">
    <title> Company </title>

    <link rel="stylesheet" href="css/bootstrap.css">

</head>
<body>
    <?php
        include("stud_header.php");
    ?>
    <main>
        <section class="company-section">
        <?php
            if(isset($_GET['applied_msg']))
            {
        ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <h4 class="h4"> <?php echo $_GET['applied_msg']; ?> </h4>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"></span>
            </button>
        </div>
        <?php
            }
        ?>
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
                    <img src="<?php echo "img/company/".$row['c_img']; ?>" class="card-img-top" alt="Image">
                        <div class="card-body">
                            <p class="card-text">
                                <table class="table">
                                    <tr>
                                        <th> Name </th>
                                        <td><?php echo $row['c_nm'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Location</th>
                                        <td><?php echo $row['job_location'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>website</th>
                                        <td><?php echo $row['c_website'] ?></td>
                                    </tr>
                                    <tr>
                                        <th colspan="2">
                                            <div class="text-center">
                                                <a href="stud_detail.php?id=<?php echo $row['c_id'] ?>" class="btn"> View Details </a>
                                            </div>
                                        </th>
                                    </tr>
                                </table>
                            </p>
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
                    <img src="<?php echo "img/company/".$row['c_img']; ?>" class="card-img-top" alt="Image">
                        <div class="card-body">
                            <p class="card-text">
                                <table class="table">
                                    <tr>
                                        <th> Name </th>
                                        <td><?php echo $row['c_nm'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Location</th>
                                        <td><?php echo $row['job_location'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>website</th>
                                        <td><?php echo $row['c_website'] ?></td>
                                    </tr>
                                    <tr>
                                        <th colspan="2">
                                            <div class="text-center">
                                                <a href="stud_detail.php?id=<?php echo $row['c_id'] ?>" class="btn"> View Details </a>
                                            </div>
                                        </th>
                                    </tr>
                                </table>
                            </p>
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