<?php
require_once __DIR__ . "/../../Controller/TouristLoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../Design/TouristLogin.css">
    <script src="../JS/TouristLogin.js" defer></script>

    <title>Tourist Login | WanderVista</title>
</head>

<body>

    <div class="container">

        <header class="top">
            <a class="brand" href="../../../index.html">
                <img src="../img/wandervista-logo.png" alt="WanderVista Logo">
                <span>WanderVista</span>
            </a>

            <nav class="topnav">
                <a href="../../../index.html">Home</a>
            </nav>
        </header>

        <div class="header">
            <h1>Tourist Login</h1>
            <p>Enter your username and password.</p>
        </div>

        <form method="post" action=""
              onsubmit="return validateLoginForm()"
              onreset="clearLoginMessage()" novalidate>

            <fieldset>
                <legend>Tourist Account</legend>

                <table>

                    <tr>
                        <td>
                            <label for="LoginUsername">Username</label>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <input type="text" id="LoginUsername"
                                name="username"
                                placeholder="Enter username"
                                value="<?php echo htmlspecialchars($UserName); ?>">

                            <p class="error" id="UserNameError">
                                <?php echo $UserNameError; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="LoginPassword">Password</label>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <input type="password" id="LoginPassword"
                                name="password"
                                placeholder="Enter password">

                            <p class="error" id="PasswordError">
                                <?php echo $PasswordError; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <input type="checkbox" id="Remember"
                                name="remember"
                                <?php if($Remember) echo "checked"; ?>>

                            <label for="Remember">Remember Me</label>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <p class="error" id="LoginMessage">
                                <?php echo $Message; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <input class="primary-button" id="submit"
                                type="submit" value="Login">
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <p>
                                New tourist?
                                <a href="TouristRegistration.php">Register here</a>
                            </p>
                        </td>
                    </tr>

                </table>
            </fieldset>

        </form>

        <footer class="footer">
            WanderVista | Offline educational project | HTML, CSS and JavaScript
        </footer>

    </div>
</body>
</html>