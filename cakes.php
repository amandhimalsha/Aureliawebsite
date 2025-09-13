<?php
    session_start();
    if (!isset($_SESSION['email'])) {
        header("Location: login.php");
        echo "<script>console.log(' not logged in...' );</script>";
    } else {
        if($_SESSION['role'] == "user") {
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
    <title>Cakes</title>
    <link rel="stylesheet" href="cakesStyles.css">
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
            <li class="navbar__item">
                <a href="http://localhost:8080/Aurelia/" class="navbar__links">Home</a>
            </li>
            <li class="navbar__item">
                <a href="cakes.php" class="navbar__links">Cakes</a>
            </li>
            <li class="navbar__item">
                <a href="flowers.html" class="navbar__links">Flowers</a>
            </li>
            <li class="navbar__item navbar__item__long">
                <a href="prewedding.html" class="navbar__links">Wedding </a>
            </li>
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
            <li class="navbar__btn ">
                <a href="myCart.php" class="button cart__btn"><i class="fa fa-shopping-cart"></i></a>
            </li>
        </ul>
    </div>

</nav>



<section id="product1" class="product section-p1">
    <h1>Cakes</h1>
    <h2>select any cake of your choice</h2>
    <div class="pro-container">
        <?php
            include './backend/dbConnect.php';
            
            $sql = "SELECT i.id, i.title, i.rate, i.rating, i.imageUrl, c.title as category
            FROM aurileah_db.item i
            INNER JOIN aurileah_db.category c on i.categoryId = c.id
            WHERE c.id=1 AND i.status = 'Active' AND c.status = 'Active';";
            
            $result = mysqli_query($conn, $sql);
            
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="pro">
            <form action="./backend/itemHandle.php" method="POST">
                <?php echo "<img src='".$row['imageUrl']. "' alt=''>"; ?>
                <!-- <img src="images/cakes/item 1.jpg" alt=""> -->
                <div class="des">
                    <span><?php echo $row['category']; ?></span>
                    <h5><?php echo $row['title']; ?></h5>
                    <input hidden="true" name="itemCode" value="<?php echo $row['id']; ?>">
                    <input hidden="true" name="itemRate" value="<?php echo $row['rate']; ?>">
                    <div class="start">
                        <?php 
                            for ($x = 0; $x < $row['rating']; $x++) {
                                echo "<i class='fas fa-star'></i>";
                            } 
                            for ($x = $row['rating']; $x < 5; $x++) {
                                echo "<i class='far fa-star'></i>";
                            }
                        ?>
                    </div>
                    <h4>Rs<?php echo $row['rate']; ?></h4>
                </div>
                <!-- <a href="./backend/itemHandle.php?function=addToCart" id="addItem" onClick='setItemId()'><i class="fal fa-shopping-cart cart"></i></a> -->
                <button type="submit" id="addItem"  name="itemSubmit"><i class="fal fa-shopping-cart cart"></i></a>
            </form>
        </div>
        <?php }} ?>
    </div>
</section>

    
</body>
</html>