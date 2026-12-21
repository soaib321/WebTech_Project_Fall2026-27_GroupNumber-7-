<?php
require_once __DIR__ . '/../../Controller/AdminDashboardController.php';
require_once __DIR__ . '/AdminLayout.php';
adminHeader($searchOnly ? 'Search' : 'Dashboard',$tabs,$type);
?>
<?php if ($searchOnly): ?>
<h2>Search Users</h2>
<?php else: ?>
<h2>Admin Dashboard</h2>
<?php if ($loginMessage): ?><p role="status"><?= esc($loginMessage) ?></p><?php endif ?>
<p><?= esc($admin['name']) ?> · <?= esc($admin['role']) ?></p>
<?php endif ?>
<form id="accountSearch" action="AdminManageUser.php" method="get" class="no-print">
    <fieldset>
        <legend>Find an account</legend>
        <div class="row">
            <label for="type">Account type</label>
            <select name="type" id="type">
            <?php foreach ($tabs as $key=>$label): ?>
                <option value="<?= $key ?>"><?= $label ?></option>
            <?php endforeach ?>
            </select>
        </div>
        <div class="row">
            <label for="q">Search</label>
            <input type="search" id="q" name="q" placeholder="Name, username, email or phone">
        </div>
        <div class="row"><span></span><div><button>Find Users</button></div></div>
    </fieldset>
</form>
<?php if (!$searchOnly): ?>
<fieldset>
    <legend>Account review</legend>
    <p class="hint no-print">Select a count to view the matching accounts. Choose Review to check details and change a status.</p>
    <?php foreach ($tabs as $key=>$label): ?>
    <div class="row summary">
        <strong><?= $label ?></strong>
        <div>
            <a href="AdminManageUser.php?type=<?= $key ?>">All (<?= array_sum($counts[$key]) ?>)</a>
            <?php foreach ($key === 'admins' ? array_keys($counts[$key]) : ['Pending','Active','Suspended'] as $state): ?>
            <a href="AdminManageUser.php?type=<?= $key ?>&amp;filter=<?= urlencode($state) ?>"><?= esc($state) ?> (<?= (int)($counts[$key][$state] ?? 0) ?>)</a>
            <?php endforeach ?>
        </div>
    </div>
    <?php endforeach ?>
</fieldset>
<?php endif; adminFooter(); ?>
