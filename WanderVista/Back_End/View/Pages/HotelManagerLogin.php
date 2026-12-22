<?php include "../../Controller/HotelManagerLoginController.php"; ?>

<!DOCTYPE html>
<html lang="en-US">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Hotel Manager Login | WanderVista</title>

        <link rel="stylesheet" href="../Design/hotelManager.css">
        <link rel="stylesheet" href="../Design/Login.css">

<script src="../JS/main.js"></script>
<script src="../JS/validation1.js"></script>
<script src="../JS/hotelManager.js"></script>
    </head>

    <body class="hotelManager">

        <div class="header">
                    <img src="../img/logo-mark.svg" id="logo" alt="WanderVista Logo">
               <div class="header-text">
                <h1>Hotel Manager Login</h1>
                <p>Welcome back! Manage your hotel with WanderVista.</p>
            </div>
        </div>

        <div class="topnav">
            <a href="HotelManagerLogin.php" class="active">Hotel Manager</a>
        </div>


        <form method="post" action="" onsubmit="return validateHotelManagerLogin()" onreset="clearAllErrors()" novalidate>

            <fieldset>
                <legend>Login Information</legend>

                <table>

                    <tr>
                        <td><label for="UserName">Username:</label></td>
                        <td>
                            <input type="text" id="UserName" name="UserName" placeholder="Enter your username" value="<?php echo htmlspecialchars($UserName); ?>">
                            <p class="error" id="UserNameError"><?php echo $UserNameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Password">Password:</label></td>
                        <td>
                            <input type="password" id="Password" name="Password" placeholder="Enter your password">
                            <p class="error" id="PasswordError"><?php echo $PasswordError; ?></p>
                        </td>
                    </tr>

                </table>

            </fieldset>




            <input type="submit" id="submit" value="Login">
            <input type="reset" id="reset" value="Reset">

           <label><input type="checkbox" name="remember" <?php if($Remember) echo "checked"; ?>> Remember Me</label>
            <p id="ResultText" class="error"><?php echo $Message; ?></p>

         <p style="text-align: center; margin-top: 15px;color: #13005f; font-size: 20px;">
    Don't have an account?
    <a href="HotelManagerRegistration.php"
       style="color: #0E7C86; text-decoration: none; font-weight: bold; font-size: 20px;">
        Register Here
    </a>
</p>

        </form>


        <div class="footer">
            <h5>WanderVista | Hotel Manager Login</h5>
        </div>

    </body>
</html>
