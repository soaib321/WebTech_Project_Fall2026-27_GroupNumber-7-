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
    <nav><a href="../../../index.html">Home</a>
        <a aria-current="page" href="AdminLogin.php">Admin Login</a>
        <a href="AdminRegistration.php">Admin Registration</a>
        <a href="AdminCreateUser.php">Create User</a></nav>
    <main>
        <h2>Admin Login</h2>
        <p>Sign in to manage WanderVista tours, stays, and traveler accounts.</p>
        <?php if ($RegistrationMessage !== ''): ?>
            <p id="RegistrationSuccess" role="status"><?= htmlspecialchars($RegistrationMessage) ?></p>
        <?php endif; ?>
        <form action="AdminLogin.php" method="post" autocomplete="off" novalidate="">
            <fieldset>
                <legend>Admin account</legend>
                <table>
                    <tr><td><label for="LoginUsername">Username</label></td>
                        <td><input id="LoginUsername" name="LoginUsername" value="<?= htmlspecialchars($UserName) ?>" placeholder="Enter username" required type="text" />
                            <p id="UsernameError"><?= htmlspecialchars($UsernameError) ?></p></td></tr>
                    <tr><td><label for="LoginPassword">Password</label></td>
                        <td><input id="LoginPassword" name="LoginPassword" placeholder="Enter password" required type="password" />
                            <p id="PasswordError"><?= htmlspecialchars($PasswordError) ?></p></td></tr>
                    <tr><td></td><td><label><input id="ShowPassword" type="checkbox" />
                        Show password</label></td></tr>
                    <tr><td></td><td><label><input id="remember" name="remember" type="checkbox"<?= $Remember ? ' checked' : '' ?> />
                        Remember Me</label></td></tr>
                </table>
                <p aria-live="polite" id="LoginError"<?= $LoginError !== '' ? '' : ' hidden' ?>><?= htmlspecialchars($LoginError) ?></p>
                <button type="submit">Login</button>
                <button type="reset">Clear</button>
                <?php if ($LoginMessage !== ''): ?>
                    <p id="LoginSuccess" role="status"><?= htmlspecialchars($LoginMessage) ?></p>
                <?php endif; ?>
                <p class="hint">New admin? <a href="AdminRegistration.php">Register here</a></p>
            </fieldset>
        </form>
    </main>
    <footer>WanderVista | Travel Site</footer>
</body>

</html>