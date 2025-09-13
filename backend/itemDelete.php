<?php
    include 'dbConnect.php';
    session_start();

    $qs = $_SERVER['QUERY_STRING'];
    parse_str($qs, $qs_arr);
    $itemId = $qs_arr['itemId'];

    if ($itemId) {
        echo "<script>console.log('itemId: " . $itemId. "' );</script>";
        
        $sql = "UPDATE `item` SET `status` = 'Inactive' WHERE (`id` = '$itemId');";
        echo "<script>console. log('sql: " . $sql. "' );</script>";
        
        try {            
            $result = mysqli_query($conn, $sql);
            echo "<script>console. log('result: " . $result."' );</script>";
            if ($result == true) {
                echo "<script>console. log('success....' );</script>";
                header("Location: http://localhost:8080/Aurelia/admin.php");
            } else {
                echo "<script>console. log('failed...' );</script>";
                header("Location: http://localhost:8080/Aurelia/error-page.html");
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
?>