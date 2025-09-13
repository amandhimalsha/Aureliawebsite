<?php
    include 'dbConnect.php';
    session_start();
    if (isset($_POST["btnSubmit"]) && isset($_FILES["fileToUpload"])) {
        $title = $_POST["title"];
        $category = (int)$_POST["category"];
        $rate = $_POST["rate"];
        $status = "Active";
        echo "<script>console.log('title: " . $title. "' );</script>";
        echo "<script>console.log('category: " . $category. "' );</script>";
        echo "<script>console.log('rate: " . $rate. "' );</script>";
        echo "<script>console.log('status: " . $status. "' );</script>";

        $filename = basename($_FILES["fileToUpload"]["name"]);
        $filePath = "images/items/" . $filename;
        $targetedFilePath = "F:/xampp/htdocs/frontend/images/items/" . $filename;

        $sql = "INSERT INTO`item` (`title`, `rate`, `status`, `categoryId`, `imageUrl`) VALUES ('$title', $rate, '$status', $category, '$filePath');";
        echo "<script>console. log('sql: " . $sql. "' );</script>";
        
        try {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetedFilePath)) {
                echo "<script>console.log('The file ". htmlspecialchars( $filename). " has been uploaded.' );</script>";
            } else {
                echo "<script>console.log('Sorry, there was an error uploading your file.' );</script>";
            }
            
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