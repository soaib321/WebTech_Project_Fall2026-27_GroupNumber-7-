<?php
require_once __DIR__ . "/../../Controller/TourManagerLoginController.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Manager Login</title>
    <link rel="stylesheet" href="../Design/TourLogin.css">
</head>
<body>
<div class="top">
    <div class="brand">
        <img src="../img/Logo.svg" class="logo">
        <div>
            <h1>WanderVista</h1>
            <p>Tour Manager Portal</p>
        </div>
    </div>
</div>
<div class="navigation">
    <a href="TourManagerRegistration.php">Register</a>
    <a href="TourManagerLogin.php">Login</a>
    <a href="TourManagerDashboard.php">Dashboard</a>
    <a href="TourPlanning.php">Tour Planning</a>
</div>
<div class="container small-box">
    <h2>Tour Manager Login</h2>
    <form method="post" action="" onsubmit="loginManager(); return document.getElementById('ResultText').classList.contains('validation-success');" novalidate>
        <fieldset>
            <legend>Login Information</legend>
            <table>
                <tr><td><label for="LoginUsername">Username:</label></td>
                    <td><input type="text" id="LoginUsername" name="LoginUsername" placeholder="Enter Your Username" value="<?php echo htmlspecialchars($LoginUsername, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="LoginUsernameError"><?php echo htmlspecialchars($LoginUsernameError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
                <tr><td><label for="LoginPassword">Password:</label></td>
                    <td><input type="password" id="LoginPassword" name="LoginPassword" placeholder="Enter Your Password">
                        <p class="error" id="LoginPasswordError"><?php echo htmlspecialchars($LoginPasswordError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
                <tr><td><label for="Remember">Remember Me:</label></td>
                    <td><label><input type="checkbox" id="Remember" name="remember" value="1" <?php if($Remember) { echo "checked"; } ?>> Remember Me</label></td></tr>
            </table>
        </fieldset>
        <p id="ResultText" <?php if($LoginSuccess) { echo 'class="validation-success"'; } ?>><?php echo htmlspecialchars($LoginMessage, ENT_QUOTES, 'UTF-8'); ?></p>
        <div class="buttons"><input type="submit" value="Login"></div>
    </form>
    <p class="center">New manager? <a href="TourManagerRegistration.php">Register here</a></p>
</div>
<div class="footer">WanderVista | Tour Manager | Created by Swachchho</div>
<script src="../JS/TourLogin.js"></script>
</body>
</html>
