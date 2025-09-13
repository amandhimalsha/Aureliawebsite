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
            <h2>Create Item</h2>
            <form action="./backend/itemCreate.php" method="POST" enctype="multipart/form-data">
                <div class="input-box">
                    <input type="text" name="title" required>
                    <label>Title</label>
                </div>
                <div class="input-box">
                    <select name="category">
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
                <div class="input-box imgInput">
                    <input type="file" id="fileToUpload" name="fileToUpload">
                    <label>Image</label>
                </div>
                <!-- <div class="img-input-box">
                    <div class="Neon Neon-theme-dragdropbox">
                        <input style="z-index: 999; opacity: 0; width: 320px; height: 200px; position: absolute; right: 0px; left: 0px; margin-right: auto; margin-left: auto;" name="files[]" id="filer_input2" multiple="multiple" type="file">
                        <div class="Neon-input-dragDrop"><div class="Neon-input-inner"><div class="Neon-input-icon"><i class="fa fa-file-image-o"></i></div><div class="Neon-input-text"><h3>Drag&amp;Drop files here</h3> <span style="display:inline-block; margin: 15px 0">or</span></div><a class="Neon-input-choose-btn blue">Browse Files</a></div></div>
                    </div>
                    <label>Image</label>
                </div> -->
                
                <button type="submit" class="btn" name="btnSubmit">Create</button>
            </form>
        </div>
    </div>
</section>
    
</body>
</html>