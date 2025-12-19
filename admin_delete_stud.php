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
        $query="DELETE FROM register WHERE id='$id'";
        $result=mysqli_query($conn,$query);
        if(!$result)
        {
            die("query failed.".mysqli_error());
        }
        else
        {
            $image=$_POST['image'];
            unlink("img/profile/".$image);
            header("location:all_stud.php?delete_msg=Student Data deleted succesfully.");
        }
    }
?>