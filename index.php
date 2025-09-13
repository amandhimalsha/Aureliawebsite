<?php
    session_start();
    if (!isset($_SESSION['email'])) {
        header("Location: login.php");
        echo "<script>console.log(' not logged in...' );</script>";
    }
     else {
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
    <title>Aurileah</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@100..900&family=Licorice&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
</head>
<body onLoad="showSlides()" >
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

    
    <!--slideshow-->
    <div class="slideshow-container">
        
        <div class="mySlides fade">
            <img src="images/1.jpg" width="100%">
            <!-- <div class="text">Caption Text</div> -->
        </div>
        <div class="mySlides fade">
            <img src="images/2.jpg" width="100%">
            <!-- <div class="text">Caption Text</div> -->
        </div>
        <div class="mySlides fade">
            <img src="images/3.jpg" width="100%">
            <!-- <div class="text">Caption Text</div> -->
        </div>
        <!-- <div class="mySlides fade">
            <img src="4.jpg" width="100%">
            <div class="text">Caption Text</div> 
        </div> -->
          
    </div>

    <!--hero section-->
    <div class="main">
        <div class="main__container">
            <div class="main__content">
                <h1>About us</h1>
                <h2>we are here to make your special day a memorable one</h2>
                <p>see what makes us different</p>
                <button class="main__btn"> <a href="/">shop now</a></button>
            </div>
            <div class="main__img--container">
                <img src="images/main.jpg" alt="pic" id="main__img" >
            </div>
        </div>
    </div>

    <!--services section-->
    <div class="services">
        <h1>Our products and services</h1>
        <div class="services__container">
            <?php
                include './backend/dbConnect.php';
                
                $sql = "SELECT * FROM category WHERE status = 'Active'";
                
                $result = mysqli_query($conn, $sql);
                
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
            ?>
                <div class="services__card">
                    <h2><?php echo $row['title']; ?></h2>
                    <p><?php echo $row['description']; ?></p>
                    <?php echo "<button><a href=".$row['redirectUrl']. ">Explore now</a></button>"?>
                </div>
            <?php }} ?>
        </div>
    </div>
    
    <!-- footer section -->
    <footer class="section-p1">
        <div class="col">
            <img class="logo" src="images/logopng.png" alt="">
        </div>
        <div class="col">
            <h4>Contact</h4>
            <p><strong>Address: </strong> 22, Jayanthi Place, Gangarama Road, Boralesgamuwa</p>
            <p><strong>Phone: </strong> +94 77 119 9903</p>
            <p><strong>Hours: </strong> 10:00 - 18:00, Mon - Sat</p>
            <div class="follow">
                <h4>Follow us</h4>
                <div class="icon">
                    <i class="fab fa-facebook-f"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-pinterest-p"></i>
                    <i class="fab fa-youtube"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <h4>About</h4>
            <a href="#">About Us</a>
            <a href="#">Delivery Information</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Contact Us</a>
        </div>
        <div class="col">
            <h4>My Account</h4>
            <a href="#">Sign In</a>
            <a href="#">View Cart</a>
            <a href="#">My Wishlist</a>
            <a href="#">Track My Order</a>
            <a href="#">Help</a>
        </div>
        <div class="col install">
            <h4>We Accept</h4>
            <!-- <img src="img/icons/payment.png" alt=""> -->
        </div>
        <div class="copyright">
            <p>© Copyrights 2023. All Rights Reserved | Designed by Amandi</p>
        </div>
    </footer>

    <script src=app.js></script>

</body>

</html>