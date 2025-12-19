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
        $query="DELETE FROM contact_us WHERE con_id='$id'";
        $result=mysqli_query($conn,$query);
        if(!$result)
        {
            die("query failed.".mysqli_error());
        }
        else
        {
            header("location:admin_contact_us.php?contact_delete_msg=deleted succesfully.");
        }
    }
?>