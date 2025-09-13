<?php
    session_start();
    if (!isset($_SESSION['email'])) {
        header("Location: login.php");
        echo "<script>console.log(' not logged in...' );</script>";
    } else {
        if($_SESSION['role'] == "admin") {
            echo "<script>console.log('logged in...' );</script>";
        } else {
            header("Location: unauthorized.html");
        }
    }

    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal</title>
    <link rel="stylesheet" href="adminStyles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@100..900&family=Licorice&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
</head>
<body>
 <!-- navbar -->
 <nav class="navbar">
    <div class="navbar__container">
        <a href="http://localhost:8080/Aurelia/" id="navbar__logo">Aurileah</a>
        <div class="navbar__toggle" id="mobile-menu" >
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
        <ul class="navbar__menu" >
            <?php
                if (!isset($_SESSION['email'])) {
                    echo '<li class="navbar__btn">
                        <a href="login.php" class="button">Login</a>
                    </li>';
                } else {
                    echo '<li class="navbar__btn">
                        <a href="./backend/logoutHande.php" class="button">Logout</a>
                    </li>';
                }
            ?>
        </ul>
    </div>

</nav>

<section id="product2" class="product section-p2">
<div class="wrapper">
        <div class="form-box login">
            <h2>Update Item</h2>
            <form action="./backend/itemUpdate.php" method="POST" enctype="multipart/form-data">
                <input hidden="true" name="itemCode" id="itemCode">
                <div class="input-box">
                    <input type="text" id="title" name="title" required>
                    <label>Title</label>
                </div>
                <div class="input-box">
                    <select name="category" id="category">
                        <!-- <option value="">- Open this select menu -</option> -->
                        <?php
                            include './backend/dbConnect.php';
                            
                            $sql = "SELECT id, title
                            FROM category
                            WHERE status = 'Active'";
                            
                            $result = mysqli_query($conn, $sql);
                            
                            if (mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='".$row['id']."'>".$row['title']."</option>";
                                }
                            } ?>
                    </select>
                    <label>Category</label>
                </div>
                <div class="input-box rateInput">
                    <input type="number" id="rate" name="rate" min="1" max="100000" step="0.01">
                    <label>Rate</label>
                </div>
                <button type="submit" class="btn" name="btnSubmit">Update</button>
            </form>
        </div>
    </div>
</section>
    
<script>
    <?php 
        $qs = $_SERVER['QUERY_STRING'];
        parse_str($qs, $qs_arr);
        $itemId = $qs_arr['itemId'];
        echo "console.log('itemId --> ".$itemId."' );";

        include './backend/dbConnect.php';

        $sql = "SELECT id, title, rate, categoryId 
        FROM item
        WHERE id = $itemId";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "setId('".$row['id']."');";
                echo "setTitle('".$row['title']."');";
                echo "setCategory('".$row['categoryId']."');";
                echo "setRate('".$row['rate']."');";
            }
        }
    ?> 
    function setId(id) {
        console.log("id->", id);
        document.getElementById('itemCode').setAttribute('value', id);
    } 
    function setTitle(title) {
        console.log("title->", title);
        document.getElementById('title').setAttribute('value', title);
    }
    function setCategory(category) {
        console.log("category->", category);
        document.getElementById('category').setAttribute('value', category);
    }
    function setRate(rate) {
        console.log("rate->", rate);
        document.getElementById('rate').setAttribute('value', rate);
    }
</script>
</body>
</html>