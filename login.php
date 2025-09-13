<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="loginStyles.css">
    <title>Document</title>
</head>
<body>
    <div class="wrapper">
        <div class="form-box login">
            <h2>Login</h2>
            <form action="./backend/loginHande.php" method="POST">
                <div class="input-box">
                    <span class="icon"><ion-icon name="mail-outline"></ion-icon></span>
                    <label>Email</label>
                    <br>
                    <!-- <br> -->
                    <input type="email" name="txtEmail" required>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
                    <label>password</label>
                    <br>
                    <!-- <br> -->
                    <input type="password" name="txtPassword" required>
                    
                </div>
                <div class="remember-forgot">
                    <label> <input type="checkbox"> Remeber me</label>
                    <a href="/">Forgot Password?</a>
                </div>
                <button type="submit" class="btn" name="btnSubmit">Login</button>
                <div class="login-register">
                    <p>Don't have an account?
                        <a href="./register.php" class="register-link">Register</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>