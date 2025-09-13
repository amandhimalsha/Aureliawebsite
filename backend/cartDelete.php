<?php
    include 'dbConnect.php';
    session_start();

    $qs = $_SERVER['QUERY_STRING'];
    parse_str($qs, $qs_arr);
    $reqId = $qs_arr['reqId'];

    if ($reqId) {
        echo "<script>console.log('cart reqId: " . $reqId. "' );</script>";
        
        $sql = "UPDATE `cart` SET `status` = 'Inactive' WHERE (`id` = '$reqId');";
        echo "<script>console. log('sql: " . $sql. "' );</script>";
        
        try {            
            $result = mysqli_query($conn, $sql);
            echo "<script>console. log('result: " . $result."' );</script>";
            if ($result == true) {
                echo "<script>console. log('success....' );</script>";
                header("Location: http://localhost:8080/Aurelia/myCart.php");
            } else {
                echo "<script>console. log('failed...' );</script>";
                header("Location: http://localhost:8080/Aurelia/error-page.html");
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
?>