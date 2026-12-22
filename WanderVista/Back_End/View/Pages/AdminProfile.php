<?php
require_once __DIR__ . '/../../Controller/AdminProfileController.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Account | WanderVista</title>
    <link rel="stylesheet" href="../Design/AdminWorkspace.css">
    <script defer src="../JS/AdminProfile.js"></script>
    <script defer src="../JS/AdminCheckUser.js"></script>
</head>
<body>
<header><img src="../img/logo-mark.svg" alt=""><h1>WanderVista</h1></header>
<nav aria-label="Administration">
    <a href="AdminDashboard.php">Dashboard</a>
    <a href="AdminCreateUser.php?type=<?php echo $type ?>">Create User</a>
    <a href="AdminManageUser.php?type=<?php echo $type ?>">Manage Users</a>
    <a href="AdminProfile.php" aria-current="page">My Account</a>
    <form method="post" action="../../Controller/AdminLogoutController.php">
        <button name="admin_logout" value="1">Logout</button>
    </form>
</nav>
<main class="panel">


<h2>My Account</h2>
<p><?php echo htmlspecialchars($admin['admin_code']) ?> · <?php echo htmlspecialchars($admin['username']) ?> · <?php echo htmlspecialchars($admin['role']) ?></p>
<?php if ($notice) { ?><p role="status"><?php echo htmlspecialchars($notice) ?></p><?php } ?>
<?php if ($errors) { ?><p role="alert"><?php echo htmlspecialchars($errors['form'] ?? 'Check the highlighted fields and re-enter your passwords.') ?></p><?php } ?>
<form id="profileForm" oninput="validateProfile()" onchange="validateProfile()" method="post">
    <fieldset>
        <legend>Contact details</legend>
        <div class="row">
            <label for="name">Full name</label>
            <div>
                <input required id="name" name="name" type="text" value="<?php echo htmlspecialchars($admin['name']) ?>">
                <small class="error"><?php echo htmlspecialchars($errors['name'] ?? '') ?></small>
            </div>
        </div>
        <div class="row">
            <label for="email">Email address</label>
            <div>
                <input required id="email" name="email" type="email" oninput="checkEmail('AdminProfileController.php')" aria-describedby="emailResponse"  value="<?php echo htmlspecialchars($admin['email']) ?>">
                <small class="error" id="emailResponse" role="status"><?php echo htmlspecialchars($errors['email'] ?? '') ?></small>
            </div>
        </div>
        <div class="row">
            <label for="phone">Phone number</label>
            <div>
                <input required id="phone" name="phone" type="tel" value="<?php echo htmlspecialchars($admin['phone']) ?>">
                <small class="error"><?php echo htmlspecialchars($errors['phone'] ?? '') ?></small>
            </div>
        </div>
    </fieldset>
    <fieldset>
        <legend>Verify changes</legend>
        <p class="hint">Enter your current password to save. Leave both new password fields blank to keep your password.</p>
        <div class="row">
            <label for="current">Current password</label>
            <input type="password" id="current" name="current" maxlength="72" required>
            <span class="error"><?php echo htmlspecialchars($errors['current'] ?? '') ?></span>
        </div>
        <div class="row">
            <label for="password">New password</label>
            <input type="password" id="password" name="password" maxlength="72" minlength="8">
            <span class="error"><?php echo htmlspecialchars($errors['password'] ?? '') ?></span>
        </div>
        <div class="row">
            <label for="confirm">Confirm new password</label>
            <input type="password" id="confirm" name="confirm" maxlength="72" minlength="8">
            <span class="error"><?php echo htmlspecialchars($errors['confirm'] ?? '') ?></span>
        </div>
    </fieldset>
    <div class="actions"><button>Save Changes</button><a href="AdminDashboard.php">Cancel</a></div>
</form>

</main>
<footer>WanderVista | Travel Site</footer>
</body>
</html>
