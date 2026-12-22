<?php
require_once __DIR__ . '/../../Controller/AdminManageUserController.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Users | WanderVista</title>
    <link rel="stylesheet" href="../Design/AdminWorkspace.css">
    <script defer src="../JS/AdminManageUser.js"></script>
</head>
<body onpageshow="resetDelete()">
<header><img src="../img/logo-mark.svg" alt=""><h1>WanderVista</h1></header>
<nav aria-label="Administration">
    <a href="AdminDashboard.php">Dashboard</a>
    <a href="AdminCreateUser.php?type=<?php echo $type ?>">Create User</a>
    <a href="AdminManageUser.php?type=<?php echo $type ?>" aria-current="page">Manage Users</a>
    <a href="AdminProfile.php">My Account</a>
    <form method="post" action="../../Controller/AdminLogoutController.php">
        <button name="admin_logout" value="1">Logout</button>
    </form>
</nav>
<main class="directory">
<?php if (!$target) { ?>
<div class="types" role="group" aria-label="Account type">
    <a href="?type=tourists" <?php if ($type === 'tourists') echo 'aria-current="page"'; ?>>Tourist</a>
    <a href="?type=tour_managers" <?php if ($type === 'tour_managers') echo 'aria-current="page"'; ?>>Tour Manager</a>
    <a href="?type=hotel_managers" <?php if ($type === 'hotel_managers') echo 'aria-current="page"'; ?>>Hotel Manager</a>
    <a href="?type=admins" <?php if ($type === 'admins') echo 'aria-current="page"'; ?>>Admin</a>
</div>
<?php } ?>

    <?php if ($error) { ?><p role="alert"><?php echo htmlspecialchars($error) ?></p><?php } ?>
    <?php if ($review) { ?>
    <h2>Review <?php echo $tabs[$type] ?> Account</h2>
    <form method="post">
        <input type="hidden" name="previous" value="<?php echo htmlspecialchars($target['status']) ?>" >
        <fieldset>
            <legend>Account details</legend>
            <?php foreach ($target as $key=>$value) { ?>
                <?php if ($key === 'id' || $value === null || $value === '') continue; ?>
                <div class="row"><strong><?php echo htmlspecialchars(ucwords(str_replace('_',' ',$key))) ?></strong><span><?php echo htmlspecialchars($value) ?></span></div>
            <?php } ?>
            <?php if (!empty($target['document_type'])) { ?>
            <p><a href="?type=tourists&amp;document=<?php echo (int)$target['id'] ?>">Download travel document</a></p>
            <?php } ?>
        </fieldset>
        <fieldset>
            <legend>Change status</legend>
            <div class="row"><label for="status">New status</label>
                <select name="status" id="status" required>
                    <option value="">Select a new status</option>
                    <?php foreach ($options as $option) { ?>
                    <?php if ($option !== $target['status']) { ?><option><?php echo htmlspecialchars($option) ?></option><?php } ?>
                    <?php } ?>
                </select>
            </div>
        </fieldset>
        <div class="actions"><button name="action" value="review">Save Status</button><a href="<?php echo htmlspecialchars($listUrl) ?>">Cancel</a></div>
    </form>
    <?php } elseif ($target) { ?>
    <h2>Delete <?php echo $tabs[$type] ?> Account?</h2>
    <form method="post" class="confirmation" onsubmit="return confirmDelete()">
        <fieldset>
            <legend>Confirm deletion</legend>
            <strong><?php echo htmlspecialchars($target['name']) ?> (@<?php echo htmlspecialchars($target['username']) ?>)</strong>
            <p><?php echo htmlspecialchars($target['email']) ?></p>
            <p>This permanently deletes the account<?php echo $type === 'tourists' ? ' and any attached travel document' : '' ?>. You cannot undo this action.</p>
            <div class="actions">
                <a href="<?php echo htmlspecialchars($listUrl) ?>">Cancel</a>
                <button id="deleteButton" class="danger" name="action" value="delete">Delete Account</button>
            </div>
        </fieldset>
    </form>
    <?php } else { ?>
    <h2>Manage Users</h2>
    <?php if ($notice) { ?><p role="status"><?php echo htmlspecialchars($notice) ?></p><?php } ?>
    <div class="toolbar">
        <form method="get" class="search" role="search">
            <input type="hidden" name="type" value="<?php echo $type ?>">
            <input type="search" name="q" aria-label="Search accounts" placeholder="Name, username, email or phone" value="<?php echo htmlspecialchars($search) ?>">
            <select name="filter" aria-label="Filter accounts">
                <option value=""><?php echo $type === 'admins' ? 'All roles' : 'All statuses' ?></option>
                <?php foreach ($options as $option) { ?>
                <option <?php echo $filter === $option ? 'selected' : '' ?>><?php echo htmlspecialchars($option) ?></option>
                <?php } ?>
            </select>
            <button>Search</button>
            <?php if ($search !== '' || $filter !== '') { ?><a href="?type=<?php echo $type ?>">Clear</a><?php } ?>
        </form>
        <a class="create" href="AdminCreateUser.php?type=<?php echo $type ?>">+ Create <?php echo $tabs[$type] ?></a>
    </div>
    <?php if ($rows) { ?>
    <table>
        <thead><tr><th><?php echo $tabs[$type] ?></th><th>Contact</th><th><?php echo $type === 'admins' ? 'Role' : 'Status' ?></th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($rows,0,10) as $row) { ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['name']) ?></strong><br>@<?php echo htmlspecialchars($row['username']) ?></td>
                <td><?php echo htmlspecialchars($row['email']) ?><br><?php echo htmlspecialchars($row['phone']) ?></td>
                <td><?php echo htmlspecialchars($row['account_state']) ?>
                <?php if ($type !== 'admins') { ?>
                    <br><a href="?<?php echo htmlspecialchars($query) . '&amp;page=' . $page . '&amp;review=' . (int)$row['id'] ?>">Review</a>
                <?php } ?>
                </td>
                <td>
                <?php if ($type === 'admins' && (int)$row['id'] === $adminId) { ?>
                    <a href="AdminProfile.php">Your account</a>
                <?php } else { ?>
                    <a href="AdminUpdateUser.php?<?php echo htmlspecialchars($query) . '&amp;page=' . $page . '&amp;edit=' . (int)$row['id'] ?>">Edit</a>
                    <a class="remove" href="?<?php echo htmlspecialchars($query) . '&amp;page=' . $page . '&amp;delete=' . (int)$row['id'] ?>">Delete</a>
                <?php } ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <div class="pager">
        <?php if ($page > 1) { ?><a href="?<?php echo htmlspecialchars($query) . '&amp;page=' . ($page - 1) ?>">Previous</a><?php } ?>
        Page <?php echo $page ?>
        <?php if (count($rows)>10) { ?><a href="?<?php echo htmlspecialchars($query) . '&amp;page=' . ($page + 1) ?>">Next</a><?php } ?>
    </div>
    <?php } elseif (!$error) { ?>
        <p class="empty"><?php echo $search !== '' ? 'No matching accounts. Try another search.' : 'No accounts of this type yet.' ?></p>
    <?php } ?>
    <?php } ?>

</main>
<footer>WanderVista | Travel Site</footer>
</body>
</html>
