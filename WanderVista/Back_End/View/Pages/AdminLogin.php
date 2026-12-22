<?php require_once __DIR__ . '/../../Controller/AdminLoginController.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Admin Login | WanderVista</title>
    <link href="../Design/AdminLogin.css" rel="stylesheet" />
    <script defer src="../JS/AdminLogin.js"></script>
</head>

<body>
    <header>
        <img src="../img/logo-mark.svg" alt="WanderVista logo" />
        <h1>WanderVista</h1>
    </header>
    <nav aria-label="Admin access">
        <a aria-current="page" href="AdminLogin.php">Admin Login</a>
        <a href="AdminRegistration.php">Admin Registration</a>
    </nav>
    <main>
        <h2>Admin Login</h2>
        <p>Sign in to manage WanderVista tours, stays, and traveler accounts.</p>
        <?php if ($RegistrationMessage !== '') { ?>
            <p id="RegistrationSuccess" role="status"><?php echo htmlspecialchars($RegistrationMessage) ?></p>
        <?php } ?>
        <form onreset="hidePassword()" action="AdminLogin.php" method="post" autocomplete="off" novalidate="">
            <fieldset>
                <legend>Admin account</legend>
                <table>
                    <tr><td><label for="LoginUsername">Username</label></td>
                        <td><input id="LoginUsername" name="LoginUsername" value="<?php echo htmlspecialchars($UserName) ?>" placeholder="Enter username" required type="text" />
                            <p id="UsernameError"><?php echo htmlspecialchars($UsernameError) ?></p></td></tr>
                    <tr><td><label for="LoginPassword">Password</label></td>
                        <td><input id="LoginPassword" name="LoginPassword" placeholder="Enter password" required type="password" />
                            <p id="PasswordError"><?php echo htmlspecialchars($PasswordError) ?></p></td></tr>
                    <tr><td></td><td><label><input id="ShowPassword" onchange="showPassword()" type="checkbox" />
                        Show password</label></td></tr>
                    <tr><td></td><td><label><input id="remember" name="remember" type="checkbox"<?php echo $Remember ? ' checked' : '' ?> />
                        Remember Me</label></td></tr>
                </table>
                <p aria-live="polite" id="LoginError"<?php echo $LoginError !== '' ? '' : ' hidden' ?>><?php echo htmlspecialchars($LoginError) ?></p>
                <button type="submit">Login</button>
                <button type="reset">Clear</button>
                <p class="hint">New admin? <a href="AdminRegistration.php">Register here</a></p>
            </fieldset>
        </form>
    </main>
    <footer>WanderVista | Travel Site</footer>
</body>

</html>