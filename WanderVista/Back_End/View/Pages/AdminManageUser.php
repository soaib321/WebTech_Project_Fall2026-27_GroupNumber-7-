<?php
require_once __DIR__ . '/../../Controller/AdminManageUserController.php';
extract(manageUsers(), EXTR_SKIP);
function esc($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Users | WanderVista</title>
    <link rel="stylesheet" href="../Design/AdminManageUser.css">
    <script defer src="../JS/AdminManageUser.js"></script>
</head>
<body>
<header>
    <img src="../img/logo-mark.svg" alt="">
    <h1>WanderVista</h1>
</header>
<nav aria-label="Account type">
    <?php foreach ($tabs as $key=>$label): ?>
    <a href="?type=<?= $key ?>" <?= $type === $key ? 'aria-current="page"' : '' ?>><?= $label ?></a>
    <?php endforeach ?>
</nav>
<main>
    <?php if ($error): ?><p role="alert"><?= esc($error) ?></p><?php endif ?>
    <?php if ($target): ?>
    <h2>Delete <?= $tabs[$type] ?> Account?</h2>
    <form method="post" class="confirmation">
        <input type="hidden" name="token" value="<?= esc($token) ?>">
        <fieldset>
            <legend>Confirm deletion</legend>
            <strong><?= esc($target['name']) ?> (@<?= esc($target['username']) ?>)</strong>
            <p><?= esc($target['email']) ?></p>
            <p>This permanently deletes the account<?= $type === 'tourists' ? ' and any attached travel document' : '' ?>. You cannot undo this action.</p>
            <div class="actions">
                <a href="<?= esc($listUrl) ?>">Cancel</a>
                <button class="danger" name="action" value="delete">Delete Account</button>
            </div>
        </fieldset>
    </form>
    <?php else: ?>
    <h2>Manage Users</h2>
    <?php if ($notice): ?><p role="status"><?= esc($notice) ?></p><?php endif ?>
    <div class="toolbar">
        <form method="get" class="search" role="search">
            <input type="hidden" name="type" value="<?= $type ?>">
            <input type="search" name="q" aria-label="Search accounts" placeholder="Name, username, email or phone" value="<?= esc($search) ?>">
            <button>Search</button>
            <?php if ($search !== ''): ?><a href="?type=<?= $type ?>">Clear</a><?php endif ?>
        </form>
        <a class="create" href="AdminCreateUser.php?type=<?= $type ?>">+ Create <?= $tabs[$type] ?></a>
    </div>
    <?php if ($rows): ?>
    <table>
        <thead><tr><th><?= $tabs[$type] ?></th><th>Contact</th><th><?= $type === 'admins' ? 'Role' : 'Status' ?></th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($rows,0,10) as $row): ?>
            <tr>
                <td><strong><?= esc($row['name']) ?></strong><br>@<?= esc($row['username']) ?></td>
                <td><?= esc($row['email']) ?><br><?= esc($row['phone']) ?></td>
                <td><?= esc($row['account_state']) ?></td>
                <td>
                <?php if ($type === 'admins' && (int)$row['id'] === $adminId): ?>
                    Your account
                <?php else: ?>
                    <a href="AdminCreateUser.php?<?= esc(http_build_query($params + ['edit'=>$row['id']])) ?>">Edit</a>
                    <a class="remove" href="?<?= esc(http_build_query($params + ['delete'=>$row['id']])) ?>">Delete</a>
                <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <div class="pager">
        <?php if ($page > 1): ?><a href="?<?= esc(http_build_query(['page'=>$page-1]+$params)) ?>">Previous</a><?php endif ?>
        Page <?= $page ?>
        <?php if (count($rows)>10): ?><a href="?<?= esc(http_build_query(['page'=>$page+1]+$params)) ?>">Next</a><?php endif ?>
    </div>
    <?php elseif (!$error): ?>
        <p class="empty"><?= $search !== '' ? 'No matching accounts. Try another search.' : 'No accounts of this type yet.' ?></p>
    <?php endif ?>
    <?php endif ?>
</main>
<footer>WanderVista | Travel Site</footer>
</body>
</html>
