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
    <title>My Cart</title>
    <link rel="stylesheet" href="cartStyles.css">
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
        </ul>
    </div>

</nav>

<section id="product1" class="product section-p0">
    <h2>My Cart</h2>
</section>

<section id="product2" class="product section-p1">
    <table class="items">
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Category</th>
            <th>Rate</th>
            <th>Quantity</th>
            <th>Amount</th>
            <th>Action</th>
        </tr>
        <?php
            include './backend/dbConnect.php';
            $userID = $_SESSION['userId'];
            echo "<script>console.log('userId-".$userID."' );</script>";
            $sql = "SELECT i.id, i.title, i.rate, i.imageUrl, ct.title as category, c.amount, c.quantity, c.id as reqId
            FROM aurileah_db.cart c, aurileah_db.item i, aurileah_db.category ct
            WHERE c.itemId = i.id AND i.categoryId = ct.id AND c.userId = $userID AND c.status = 'Active';";
            
            $result = mysqli_query($conn, $sql);
            $index = 1;
            $total = 0;
            // echo "<script>console.log('rows--".$result."' );</script>";
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $total = $total + $row['amount'];
        ?>
            <tr>
                <td><?php echo $index; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['rate']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo $row['amount']; ?></td>
                <td>
                    <div class="tblAction">
                        <!-- <a href="./adminItemUpdate.php?itemId=<?php echo $row['id']; ?>" class="editBtn"><i class="fa fa-pencil"></i></button> -->
                        <a href="./backend/cartDelete.php?reqId=<?php echo $row['reqId']; ?>" class="deleteBtn"><i class="fa fa-trash"></i></button>
                    </div>
                </td>
            </tr>
        <?php $index = $index + 1;}
    }
    echo "<div class='product section-p3'>
    <p><b>Total:</b> ".$total."</p>
    </div>
    <div class='product section-p3'>
    <a href='./backend/checkout.php?userId=".$userID."' class='button checkout'>Checkout</a>
    </div>";
     ?>     
    </table>
</section>


    
</body>
</html>