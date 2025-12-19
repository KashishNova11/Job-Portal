<?php
    session_start();
    session_unset();
    session_destroy();
    // unset($_SESSION['id']);
    header("location:home.php");
?>