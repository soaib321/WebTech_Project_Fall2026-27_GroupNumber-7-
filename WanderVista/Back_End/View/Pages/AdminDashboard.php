<?php
require_once __DIR__ . '/../../Controller/AdminDashboardController.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | WanderVista</title>
    <link rel="stylesheet" href="../Design/AdminWorkspace.css">
    <script defer src="../JS/AdminDashboard.js"></script>
</head>
<body>
<header><img src="../img/logo-mark.svg" alt=""><h1>WanderVista</h1></header>
<nav aria-label="Administration">
    <a href="AdminDashboard.php" aria-current="page">Dashboard</a>
    <a href="AdminCreateUser.php?type=<?php echo $type ?>">Create User</a>
    <a href="AdminManageUser.php?type=<?php echo $type ?>">Manage Users</a>
    <a href="AdminProfile.php">My Account</a>
    <form method="post" action="../../Controller/AdminLogoutController.php">
        <button name="admin_logout" value="1">Logout</button>
    </form>
</nav>
<main class="panel">

<h2>Admin Dashboard</h2>
<?php if ($loginMessage) { ?><p role="status"><?php echo htmlspecialchars($loginMessage) ?></p><?php } ?>
<p><?php echo htmlspecialchars($admin['name']) ?> · <?php echo htmlspecialchars($admin['role']) ?></p>
<form id="accountSearch" action="AdminManageUser.php" method="get" class="no-print">
    <fieldset>
        <legend>Find an account</legend>
        <div class="row">
            <label for="type">Account type</label>
            <select name="type" id="type" required>
            <?php foreach ($tabs as $key=>$label) { ?>
                <option value="<?php echo $key ?>"><?php echo $label ?></option>
            <?php } ?>
            </select>
        </div>
        <div class="row">
            <label for="q">Search</label>
            <input type="search" id="q" oninput="validateSearch()" name="q" placeholder="Name, username, email or phone">
        </div>
        <div class="row"><span></span><div><button>Find Users</button></div></div>
    </fieldset>
</form>
<fieldset>
    <legend>Account review</legend>
    <p class="hint no-print">Select a count to view the matching accounts. Choose Review to check details and change a status.</p>
    <?php foreach ($tabs as $key=>$label) { ?>
    <div class="row summary">
        <strong><?php echo $label ?></strong>
        <div>
            <a href="AdminManageUser.php?type=<?php echo $key ?>">All (<?php echo array_sum($counts[$key]) ?>)</a>
            <?php foreach ($key === 'admins' ? array_keys($counts[$key]) : ['Pending','Active','Suspended'] as $state) { ?>
            <a href="AdminManageUser.php?type=<?php echo $key ?>&amp;filter=<?php echo urlencode($state) ?>"><?php echo htmlspecialchars($state) ?> (<?php echo (int)($counts[$key][$state] ?? 0) ?>)</a>
            <?php } ?>
        </div>
    </div>
    <?php } ?>
</fieldset>

</main>
<footer>WanderVista | Travel Site</footer>
</body>
</html>
