<?php
    include 'dbConnect.php';
    session_start();
    if (isset($_POST["btnSubmit"])) {
        $id = $_POST["itemCode"];
        $title = $_POST["title"];
        $category = (int)$_POST["category"];
        $rate = $_POST["rate"];
        $status = "Active";
        echo "<script>console.log('id: " . $id. "' );</script>";
        echo "<script>console.log('title: " . $title. "' );</script>";
        echo "<script>console.log('category: " . $category. "' );</script>";
        echo "<script>console.log('rate: " . $rate. "' );</script>";
        echo "<script>console.log('status: " . $status. "' );</script>";
        
        $sql = "UPDATE `item` SET `title` = '$title', `rate` = $rate, `categoryId` = $category WHERE (`id` = '$id');";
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