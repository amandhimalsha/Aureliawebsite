<?php
    include 'dbConnect.php';
    session_start();
    if (isset($_POST["itemSubmit"])) {
        $itemId = (int)$_POST["itemCode"];
        $userId = (int)$_SESSION['userId'];
        $rate = $_POST['itemRate'];
        $qty = 1;
        $amount = $qty * $rate;
        $status = "Active";
        date_default_timezone_set("Asia/Colombo");
        $createdAt = date("Y-m-d h:i:sa");
        
        $sql = "INSERT INTO `cart` (`userId`, `itemId`, `quantity`, `amount`, `status`, `createdAt`) VALUES ($userId, $itemId, $qty, $amount, '$status', '$createdAt');";
        echo "<script>console. log('sql: " . $sql. "' );</script>";
        
        try {
            $result = mysqli_query($conn, $sql);
            echo "<script>console. log('result: " . $result."' );</script>";
            if ($result == true) {
                echo "<script>console. log('success....' );</script>";
                header("Location: http://localhost:8080/Aurelia/cakes.php");
            } else {
                echo "<script>console. log('failed...' );</script>";
                header("Location: http://localhost:8080/Aurelia/error-page.html");
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
?>