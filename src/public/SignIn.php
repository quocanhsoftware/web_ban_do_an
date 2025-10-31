<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="icon" href="https://png.pngtree.com/png-vector/20240423/ourmid/pngtree-fried-pork-meat-with-spicy-korean-sauce--bulgogi-png-image_12306610.png" type="image/png">
    <link rel="stylesheet" href="../styles/SignIn.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <div class="login-container" id="login">
                <form id="signinForm" onsubmit="return handleSignIn(event)">
                    <div class="top">
                        <span>Back to <a href="Login.html">Login</a></span>
                        <header>Sign In</header>
                    </div>
                    <div class="input-box">
                        <input type="text" class="input-field" id="username" placeholder="Username or Email" required>
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="input-box">
                        <input type="password" class="input-field" id="password" placeholder="Password" required>
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="input-box">
                        <input type="submit" class="submit" value="Sign In">
                    </div>
                    <div class="two-col">
                        <div class="one">
                            <input type="checkbox" id="signin-check">
                            <label for="signin-check"> Remember Me</label>
                        </div>
                        <div class="two">
                            <label><a href="#">Forgot password?</a></label>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="../scripts/SignIn.js"></script>
</body>
</html>
