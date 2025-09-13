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

<section id="product1" class="product section-p0">
    <h2>Admin Portal</h2>
    <a href="./adminItemCreate.php" class="button">Create New Item</a>
</section>

<section id="product2" class="product section-p1">
    <table class="items">
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Category</th>
            <th>Rate</th>
            <th>Rating</th>
            <th>Action</th>
        </tr>
        <?php
            include './backend/dbConnect.php';
            
            $sql = "SELECT i.id, i.title, i.rate, i.rating, i.imageUrl, c.title as category
            FROM aurileah_db.item i, aurileah_db.category c
            WHERE i.categoryId = c.id AND i.status = 'Active' AND c.status = 'Active'";
            
            $result = mysqli_query($conn, $sql);
            $index = 1;
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    
        ?>
            <tr>
                <td><?php echo $index; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['rate']; ?></td>
                <td class="rating"><?php 
                    for ($x = 0; $x < $row['rating']; $x++) {
                        echo "<i class='fas fa-star'></i>";
                    } 
                    for ($x = $row['rating']; $x < 5; $x++) {
                        echo "<i class='far fa-star'></i>";
                    }
                ?></td>
                <td>
                    <div class="tblAction">
                        <a href="./adminItemUpdate.php?itemId=<?php echo $row['id']; ?>" class="editBtn"><i class="fa fa-pencil"></i></button>
                        <a href="./backend/itemDelete.php?itemId=<?php echo $row['id']; ?>" class="deleteBtn"><i class="fa fa-trash"></i></button>
                    </div>
                </td>
            </tr>
        <?php $index = $index + 1;}} ?>        
    </table>
</section>
    
</body>
</html>