<?php
require_once __DIR__ . '/../../Controller/AdminProfileController.php';
require_once __DIR__ . '/AdminLayout.php';
adminHeader('Profile',$tabs,$type);
?>
<h2>My Account</h2>
<p><?= esc($admin['admin_code']) ?> · <?= esc($admin['username']) ?> · <?= esc($admin['role']) ?></p>
<?php if ($notice): ?><p role="status"><?= esc($notice) ?></p><?php endif ?>
<?php if ($errors): ?><p role="alert"><?= esc($errors['form'] ?? 'Check the highlighted fields and re-enter your passwords.') ?></p><?php endif ?>
<form id="profileForm" method="post">
    <input type="hidden" name="token" value="<?= esc($token) ?>">
    <fieldset>
        <legend>Contact details</legend>
        <?php foreach ($fields as $key=>$label): ?>
        <div class="row">
            <label for="<?= $key ?>"><?= $label ?></label>
            <input required id="<?= $key ?>" name="<?= $key ?>" type="<?= ['name'=>'text','phone'=>'tel','email'=>'email'][$key] ?>" value="<?= esc($admin[$key]) ?>">
            <?php if (isset($errors[$key])): ?><span class="error"><?= esc($errors[$key]) ?></span><?php endif ?>
        </div>
        <?php endforeach ?>
    </fieldset>
    <fieldset>
        <legend>Verify changes</legend>
        <p class="hint">Enter your current password to save. Leave both new password fields blank to keep your password.</p>
        <?php foreach (['current'=>'Current password','password'=>'New password','confirm'=>'Confirm new password'] as $key=>$label): ?>
        <div class="row">
            <label for="<?= $key ?>"><?= $label ?></label>
            <input type="password" id="<?= $key ?>" name="<?= $key ?>" maxlength="72" <?= $key==='current' ? 'required autocomplete="current-password"' : 'minlength="8" autocomplete="new-password"' ?>>
            <?php if (isset($errors[$key])): ?><span class="error"><?= esc($errors[$key]) ?></span><?php endif ?>
        </div>
        <?php endforeach ?>
    </fieldset>
    <div class="actions"><button>Save Changes</button><a href="AdminDashboard.php">Cancel</a></div>
</form>
<?php adminFooter(); ?>
