<?php
function esc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function adminHeader($page, $tabs, $type, $showTypes = false)
{
    $menu = ['Dashboard'=>'Dashboard','CreateUser'=>'Create User','ManageUser'=>'Manage Users'];
    $menu['Profile'] = 'My Account';
    $script = basename($_SERVER['SCRIPT_NAME']);
    if ($script === 'AdminUpdateUser.php') $script = 'AdminCreateUser.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $menu[$page] ?> | WanderVista</title>
    <link rel="stylesheet" href="../Design/AdminWorkspace.css">
    <?php if (in_array($script, ['AdminDashboard.php','AdminCreateUser.php','AdminManageUser.php','AdminProfile.php'], true)): ?>
    <script defer src="../JS/<?= basename($script,'.php') ?>.js"></script>
    <?php endif ?>
</head>
<body>
<header><img src="../img/logo-mark.svg" alt=""><h1>WanderVista</h1></header>
<nav aria-label="Administration">
    <?php foreach ($menu as $key=>$label): ?>
    <a href="<?= 'Admin'.$key.'.php' ?><?= in_array($key,['CreateUser','ManageUser']) ? '?type='.$type : '' ?>"
       <?= $page === $key ? 'aria-current="page"' : '' ?>><?= $label ?></a>
    <?php endforeach ?>
    <form method="post" action="../../Controller/AdminLogoutController.php">
        <button name="admin_logout" value="<?= esc(accountToken('logout','admins',0)) ?>">Logout</button>
    </form>
</nav>
<main class="<?= $script === 'AdminManageUser.php' ? 'directory' : 'panel' ?>">
    <?php if ($showTypes && count($tabs)>1): ?>
    <div class="types" role="group" aria-label="Account type">
        <?php foreach ($tabs as $key=>$label): ?>
        <a href="?type=<?= $key ?>" <?= $type === $key ? 'aria-current="page"' : '' ?>><?= $label ?></a>
        <?php endforeach ?>
    </div>
    <?php endif ?>
<?php
}
function adminFooter()
{
?>
</main>
<footer>WanderVista | Travel Site</footer>
</body>
</html>
<?php
}
