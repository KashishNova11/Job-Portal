<?php
    session_start();
    if(!isset($_SESSION['id']))
    {
        header("location:admin_login.php");
    }
    include "config.php";
    if(isset($_GET['id']))
    {
        $id=$_GET['id'];
        $query="DELETE FROM job_applied WHERE applied_id='$id'";
        $result=mysqli_query($conn,$query);
        if(!$result)
        {
            die("query failed.".mysqli_error());
        }
        else
        {
            $image=$_row['image']['name'];
            // move_uploaded_file($_FILES['image']['tmp_name'],"img/profile/".$_FILES['image']['name']);
            unlink("img/applied/".$image);
            // unlink("img/applied/".$image);
            header("location:applied_stud.php?applied_delete_msg=Data deleted succesfully.");
        }
    }
?>