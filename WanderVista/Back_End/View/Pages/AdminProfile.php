<?php
require_once __DIR__ . '/../../Controller/AdminProfileController.php';
require_once __DIR__ . '/AdminLayout.php';
adminHeader('Profile',$tabs,$type);
?>
<script defer src="../JS/AdminCheckUser.js"></script>
<h2>My Account</h2>
<p><?= esc($admin['admin_code']) ?> · <?= esc($admin['username']) ?> · <?= esc($admin['role']) ?></p>
<?php if ($notice): ?><p role="status"><?= esc($notice) ?></p><?php endif ?>
<?php if ($errors): ?><p role="alert"><?= esc($errors['form'] ?? 'Check the highlighted fields and re-enter your passwords.') ?></p><?php endif ?>
<form id="profileForm" method="post">
    <input type="hidden" id="accountToken" name="token" value="<?= esc($token) ?>">
    <fieldset>
        <legend>Contact details</legend>
        <div class="row">
            <label for="name">Full name</label>
            <div>
                <input required id="name" name="name" type="text" value="<?= esc($admin['name']) ?>">
                <small class="error"><?= esc($errors['name'] ?? '') ?></small>
            </div>
        </div>
        <div class="row">
            <label for="email">Email address</label>
            <div>
                <input required id="email" name="email" type="email" oninput="checkEmail('AdminProfileController.php')" aria-describedby="emailResponse"  value="<?= esc($admin['email']) ?>">
                <small class="error" id="emailResponse" role="status"><?= esc($errors['email'] ?? '') ?></small>
            </div>
        </div>
        <div class="row">
            <label for="phone">Phone number</label>
            <div>
                <input required id="phone" name="phone" type="tel" value="<?= esc($admin['phone']) ?>">
                <small class="error"><?= esc($errors['phone'] ?? '') ?></small>
            </div>
        </div>
    </fieldset>
    <fieldset>
        <legend>Verify changes</legend>
        <p class="hint">Enter your current password to save. Leave both new password fields blank to keep your password.</p>
        <div class="row">
            <label for="current">Current password</label>
            <input type="password" id="current" name="current" maxlength="72" required>
            <span class="error"><?= esc($errors['current'] ?? '') ?></span>
        </div>
        <div class="row">
            <label for="password">New password</label>
            <input type="password" id="password" name="password" maxlength="72" minlength="8">
            <span class="error"><?= esc($errors['password'] ?? '') ?></span>
        </div>
        <div class="row">
            <label for="confirm">Confirm new password</label>
            <input type="password" id="confirm" name="confirm" maxlength="72" minlength="8">
            <span class="error"><?= esc($errors['confirm'] ?? '') ?></span>
        </div>
    </fieldset>
    <div class="actions"><button>Save Changes</button><a href="AdminDashboard.php">Cancel</a></div>
</form>
<?php adminFooter(); ?>
