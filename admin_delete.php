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
        $query="DELETE FROM company WHERE c_id='$id'";
        $result=mysqli_query($conn,$query);
        if(!$result)
        {
            die("query failed.".mysqli_error());
        }
        else
        {
            $c_img=$_POST['c_img'];
            unlink("img/company/".$c_img);
            header("location:admin_company.php?delete_msg=Data deleted succesfully.");
        }
    }
?>