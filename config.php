<?php
    $conn= mysqli_connect('localhost','root','','simplyhired');
    if($conn)
    {
        echo "";
    }
    else
    {
        die ("connection failed beacuse" .mysqli_connect_error());
    }
?>