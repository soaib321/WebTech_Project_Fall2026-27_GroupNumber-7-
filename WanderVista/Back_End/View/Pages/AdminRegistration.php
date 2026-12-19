<?php require_once __DIR__ . '/../../Controller/AdminRegistrationController.php'; ?>
<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Admin Registration | WanderVista</title>
    <link href="../Design/AdminRegistration.css" rel="stylesheet" />
    <script defer src="../JS/AdminRegistration.js"></script>
</head>

<body>
    <header>
        <img src="../img/logo-mark.svg" alt="WanderVista logo" />
        <h1>WanderVista</h1>
    </header>
    <nav><a href="../../../index.html">Home</a>
        <a href="AdminLogin.php">Admin Login</a>
        <a aria-current="page" href="AdminRegistration.php">Admin Registration</a>
        <a href="AdminCreateUser.php">Create User</a></nav>
    <main>
        <h2>Admin Registration</h2>
        <p>Set up an administrator account for WanderVista travel operations.</p>
        <form action="AdminRegistration.php" method="post" autocomplete="off" novalidate="">
            <fieldset>
                <legend>Contact and role</legend>
                <table>
                    <tr><td><label for="AdminName">Full name</label></td>
                        <td><input id="AdminName" name="AdminName" value="<?= htmlspecialchars($Name) ?>" placeholder="Enter full name" type="text" />
                            <p id="NameError"><?= htmlspecialchars($NameError) ?></p></td></tr>
                    <tr><td><label for="AdminID">Admin ID</label></td>
                        <td><input id="AdminID" name="AdminID" value="<?= htmlspecialchars($AdminID) ?>" placeholder="e.g. ADM-1234" type="text" />
                            <p id="AdminIDError"><?= htmlspecialchars($AdminIDError) ?></p></td></tr>
                    <tr><td><label for="AdminEmail">Email</label></td>
                        <td><input id="AdminEmail" name="AdminEmail" value="<?= htmlspecialchars($Email) ?>" placeholder="name@example.com" type="email" />
                            <p id="EmailError"><?= htmlspecialchars($EmailError) ?></p></td></tr>
                    <tr><td><label for="AdminPhone">Phone</label></td>
                        <td><input id="AdminPhone" name="AdminPhone" value="<?= htmlspecialchars($Phone) ?>" placeholder="Enter 11 digits" type="text" />
                            <p id="PhoneError"><?= htmlspecialchars($PhoneError) ?></p></td></tr>
                    <tr><td><label for="AdminRole">Admin role</label></td>
                        <td><select id="AdminRole" name="AdminRole">
                            <option value="">-- Select role --</option>
                            <option value="Super Admin"<?= $Role === 'Super Admin' ? ' selected' : '' ?>>Super Admin</option>
                            <option value="Tour Operations Admin"<?= $Role === 'Tour Operations Admin' ? ' selected' : '' ?>>Tour Operations Admin</option>
                            <option value="Hotel &amp; Booking Admin"<?= $Role === 'Hotel & Booking Admin' ? ' selected' : '' ?>>Hotel &amp; Booking Admin</option>
                        </select><p id="RoleError"><?= htmlspecialchars($RoleError) ?></p></td></tr>
                </table>
            </fieldset>
            <fieldset>
                <legend>Travel operations access</legend>
                <p class="hint">Access is assigned automatically based on the admin role.</p>
                <label><input disabled name="permission" type="checkbox" value="TourManagers"<?= in_array('TourManagers', $permissions[$Role] ?? [], true) ? ' checked' : '' ?> /> Tour managers</label><br />
                <label><input disabled name="permission" type="checkbox" value="HotelManagers"<?= in_array('HotelManagers', $permissions[$Role] ?? [], true) ? ' checked' : '' ?> /> Hotel managers and stays</label><br />
                <label><input disabled name="permission" type="checkbox" value="Tourists"<?= in_array('Tourists', $permissions[$Role] ?? [], true) ? ' checked' : '' ?> /> Travelers</label><br />
                <label><input disabled name="permission" type="checkbox" value="Reports"<?= in_array('Reports', $permissions[$Role] ?? [], true) ? ' checked' : '' ?> /> Booking reports</label>
                <p id="PermissionError"></p>
            </fieldset>
            <fieldset>
                <legend>Sign-in details</legend>
                <table>
                    <tr><td><label for="UserName">Username</label></td>
                        <td><input id="UserName" name="UserName" value="<?= htmlspecialchars($UserName) ?>" placeholder="4 - 15 characters" type="text" />
                            <p id="UserNameError"><?= htmlspecialchars($UserNameError) ?></p></td></tr>
                    <tr><td><label for="Password">Password</label></td>
                        <td><input id="Password" name="Password" placeholder="Choose a password" type="password" />
                            <p class="hint">At least 8 characters, including uppercase, lowercase, and a number.</p>
                            <p id="PasswordError"><?= htmlspecialchars($PasswordError) ?></p></td></tr>
                    <tr><td><label for="ConfirmPassword">Confirm password</label></td>
                        <td><input id="ConfirmPassword" name="ConfirmPassword" placeholder="Re-enter password" type="password" />
                            <p id="ConfirmError"><?= htmlspecialchars($ConfirmError) ?></p></td></tr>
                </table>
            </fieldset>
            <p aria-live="polite" id="ResultError"<?= $ResultError !== '' ? '' : ' hidden' ?>><?= htmlspecialchars($ResultError) ?></p>
            <p class="hint">Already registered? <a href="AdminLogin.php">Login here</a></p>
            <input type="submit" value="Register" />
            <input type="reset" value="Reset" />
        </form>
    </main>
    <footer>WanderVista | Travel Site</footer>
</body>

</html>