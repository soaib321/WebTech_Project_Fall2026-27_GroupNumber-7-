<?php require_once __DIR__ . '/../../Controller/AdminRegistrationController.php'; ?>
<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Admin Registration | WanderVista</title>
    <link href="../Design/AdminRegistration.css" rel="stylesheet" />
    <script defer src="../JS/AdminRegistration.js"></script>
    <script defer src="../JS/AdminCheckUser.js"></script>
</head>

<body>
    <header>
        <img src="../img/logo-mark.svg" alt="WanderVista logo" />
        <h1>WanderVista</h1>
    </header>
    <nav aria-label="Admin access">
        <a href="AdminLogin.php">Admin Login</a>
        <a aria-current="page" href="AdminRegistration.php">Admin Registration</a>
    </nav>
    <main>
        <h2>Admin Registration</h2>
        <p>Set up an administrator account for WanderVista travel operations.</p>
        <form onreset="clearAllErrors()" action="AdminRegistration.php" method="post" autocomplete="off" novalidate="">
            <fieldset>
                <legend>Contact and role</legend>
                <table>
                    <tr><td><label for="AdminName">Full name</label></td>
                        <td><input id="AdminName" name="AdminName" value="<?php echo htmlspecialchars($Name) ?>" placeholder="Enter full name" type="text" />
                            <p id="NameError"><?php echo htmlspecialchars($NameError) ?></p></td></tr>
                    <tr><td><label for="admin_code">Admin ID</label></td>
                        <td><input id="admin_code" oninput="checkAdminID('AdminRegistrationController.php')" aria-describedby="admin_codeResponse" name="AdminID" value="<?php echo htmlspecialchars($AdminID) ?>" placeholder="e.g. ADM-1234" type="text" />
                            <p role="status" class="error" id="admin_codeResponse"><?php echo htmlspecialchars($AdminIDError) ?></p></td></tr>
                    <tr><td><label for="email">Email</label></td>
                        <td><input id="email" oninput="checkEmail('AdminRegistrationController.php')" aria-describedby="emailResponse" name="AdminEmail" value="<?php echo htmlspecialchars($Email) ?>" placeholder="name@example.com" type="email" />
                            <p role="status" class="error" id="emailResponse"><?php echo htmlspecialchars($EmailError) ?></p></td></tr>
                    <tr><td><label for="AdminPhone">Phone</label></td>
                        <td><input id="AdminPhone" name="AdminPhone" value="<?php echo htmlspecialchars($Phone) ?>" placeholder="Enter 11 digits" type="text" />
                            <p id="PhoneError"><?php echo htmlspecialchars($PhoneError) ?></p></td></tr>
                    <tr><td><label for="AdminRole">Admin role</label></td>
                        <td><select id="AdminRole" name="AdminRole">
                            <option value="">-- Select role --</option>
                            <option value="Super Admin"<?php echo $Role === 'Super Admin' ? ' selected' : '' ?>>Super Admin</option>
                            <option value="Tour Operations Admin"<?php echo $Role === 'Tour Operations Admin' ? ' selected' : '' ?>>Tour Operations Admin</option>
                            <option value="Hotel &amp; Booking Admin"<?php echo $Role === 'Hotel & Booking Admin' ? ' selected' : '' ?>>Hotel &amp; Booking Admin</option>
                        </select><p id="RoleError"><?php echo htmlspecialchars($RoleError) ?></p></td></tr>
                </table>
            </fieldset>
            <fieldset>
                <legend>Sign-in details</legend>
                <table>
                    <tr><td><label for="username">Username</label></td>
                        <td><input id="username" oninput="checkUser('AdminRegistrationController.php')" aria-describedby="userresponse" name="UserName" value="<?php echo htmlspecialchars($UserName) ?>" placeholder="4 - 15 characters" type="text" />
                            <p id="userresponse" role="status" class="error"><?php echo htmlspecialchars($UserNameError) ?></p></td></tr>
                    <tr><td><label for="Password">Password</label></td>
                        <td><input id="Password" name="Password" placeholder="Choose a password" type="password" />
                            <p class="hint">At least 8 characters, including uppercase, lowercase, and a number.</p>
                            <p id="PasswordError"><?php echo htmlspecialchars($PasswordError) ?></p></td></tr>
                    <tr><td><label for="ConfirmPassword">Confirm password</label></td>
                        <td><input id="ConfirmPassword" name="ConfirmPassword" placeholder="Re-enter password" type="password" />
                            <p id="ConfirmError"><?php echo htmlspecialchars($ConfirmError) ?></p></td></tr>
                </table>
            </fieldset>
            <p aria-live="polite" id="ResultError"<?php echo $ResultError !== '' ? '' : ' hidden' ?>><?php echo htmlspecialchars($ResultError) ?></p>
            <p class="hint">Already registered? <a href="AdminLogin.php">Login here</a></p>
            <input type="submit" value="Register" />
            <input type="reset" value="Reset" />
        </form>
    </main>
    <footer>WanderVista | Travel Site</footer>
</body>

</html>