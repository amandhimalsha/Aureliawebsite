<?php
    $host="localhost";
    $username="root";
    $password="";
    $db="aurileah_db";
    $port="3306";
    
    $conn = mysqli_connect($host, $username, $password, $db,$port);
    
    if($conn->connect_error){
        echo "Failed to connect DB".$conn->connect_error;
    }
?>