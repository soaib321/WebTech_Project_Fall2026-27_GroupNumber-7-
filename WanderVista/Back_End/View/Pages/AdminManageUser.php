<?php
require_once __DIR__ . '/../../Controller/AdminManageUserController.php';
extract(manageUsers(), EXTR_SKIP);
?>
<?php require_once __DIR__ . '/AdminLayout.php'; adminHeader('ManageUser', $tabs, $type, !$target); ?>
    <?php if ($error): ?><p role="alert"><?= esc($error) ?></p><?php endif ?>
    <?php if ($review): ?>
    <h2>Review <?= $tabs[$type] ?> Account</h2>
    <form method="post">
        <input type="hidden" name="token" value="<?= esc($token) ?>">
        <fieldset>
            <legend>Account details</legend>
            <?php foreach ($target as $key=>$value): ?>
                <?php if ($key === 'id' || $value === null || $value === '') continue; ?>
                <div class="row"><strong><?= esc(ucwords(str_replace('_',' ',$key))) ?></strong><span><?= esc($value) ?></span></div>
            <?php endforeach ?>
            <?php if (!empty($target['document_type'])): ?>
            <p><a href="?type=tourists&amp;document=<?= (int)$target['id'] ?>">Download travel document</a></p>
            <?php endif ?>
        </fieldset>
        <fieldset>
            <legend>Change status</legend>
            <div class="row"><label for="status">New status</label>
                <select name="status" id="status" required>
                    <option value="">Select a new status</option>
                    <?php foreach ($options as $option): ?>
                    <?php if ($option !== $target['status']): ?><option><?= esc($option) ?></option><?php endif ?>
                    <?php endforeach ?>
                </select>
            </div>
        </fieldset>
        <div class="actions"><button name="action" value="review">Save Status</button><a href="<?= esc($listUrl) ?>">Cancel</a></div>
    </form>
    <?php elseif ($target): ?>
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
            <select name="filter" aria-label="Filter accounts">
                <option value=""><?= $type === 'admins' ? 'All roles' : 'All statuses' ?></option>
                <?php foreach ($options as $option): ?>
                <option <?= $filter === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                <?php endforeach ?>
            </select>
            <button>Search</button>
            <?php if ($search !== '' || $filter !== ''): ?><a href="?type=<?= $type ?>">Clear</a><?php endif ?>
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
                <td><?= esc($row['account_state']) ?>
                <?php if ($type !== 'admins'): ?>
                    <br><a href="?<?= esc(http_build_query($params + ['review'=>$row['id']])) ?>">Review</a>
                <?php endif ?>
                </td>
                <td>
                <?php if ($type === 'admins' && (int)$row['id'] === $adminId): ?>
                    <a href="AdminProfile.php">Your account</a>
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
<?php adminFooter(); ?>
