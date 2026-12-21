<?php require_once __DIR__ . '/../../Controller/AdminCreateUserController.php'; ?>
<?php require_once __DIR__ . '/AdminLayout.php'; adminHeader($editing ? 'ManageUser' : 'CreateUser', $tabs, $type, !$editing); ?>
    <h2><?= $editing ? 'Edit' : 'Create' ?> <?= $tabs[$type] ?> Account</h2>
    <?php if ($editing && $type === 'tourists' && !empty($original['document_type'])): ?>
    <p><a href="AdminManageUser.php?type=tourists&amp;document=<?= (int)$original['id'] ?>">Download travel document</a></p>
    <?php endif ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="token" value="<?= esc($token) ?>">
        <?php if ($notice): ?><p role="status"><?= esc($notice) ?></p><?php endif ?>
        <?php if ($errors): ?>
        <p role="alert"><?= esc($errors['form'] ?? 'Check the highlighted fields.') ?> Re-enter any new passwords<?= $type === 'tourists' ? ' and reselect any document' : '' ?>.</p>
        <?php endif ?>
        <?php foreach ($sections as $heading=>$fields): ?>
        <fieldset>
            <legend><?= $heading === 'Contact details' ? 'Personal and contact details' : $heading ?></legend>
            <?php foreach ($fields as $key=>[$label,$control,$rule]):
                $value = $values[$key] ?? ($key === 'status' ? 'Active' : '');
            ?>
                <div class="row<?= isset($errors[$key]) ? ' invalid' : '' ?>">
                <?php if ($control === 'checks'): ?>
                    <span id="<?= $key ?>"><?= $label ?></span>
                    <div class="choices" role="group" aria-labelledby="<?= $key ?>">
                    <?php foreach ($rule as $item): ?>
                        <label><input type="checkbox" name="<?= $key ?>[]" value="<?= esc($item) ?>" <?= in_array($item,(array)$value,true) ? 'checked' : '' ?>> <?= esc($item) ?></label>
                    <?php endforeach ?>
                    </div>
                <?php else: ?>
                    <label for="<?= $key ?>"><?= $key === 'travel_document' ? 'Travel document (optional)' : $label ?></label>
                    <?php if ($control === 'select'): ?>
                    <select id="<?= $key ?>" name="<?= $key ?>" required>
                        <option value="">Select an option</option>
                        <?php foreach ($rule as $item): ?>
                        <option <?= $item === $value ? 'selected' : '' ?>><?= esc($item) ?></option>
                        <?php endforeach ?>
                    </select>
                    <?php else: ?>
                    <input id="<?= $key ?>" name="<?= $key ?>" type="<?= $control ?>"
                        <?php if ($control === 'file'): ?>accept=".pdf,.jpg,.jpeg,.png"
                        <?php else: ?>
                        value="<?= esc($value) ?>" <?= $key !== 'website' && !($editing && $control === 'password') ? 'required' : '' ?>
                        <?php if ($control === 'number'): ?>min="<?= $rule[0] ?>" max="<?= $rule[1] ?>"
                        <?php elseif ($control === 'password'): ?>autocomplete="new-password" minlength="8" maxlength="72"
                        <?php else: ?>maxlength="<?= $rule ?>"
                        <?php endif; endif ?>>
                    <?php endif ?>
                <?php endif ?>
                <?php if ($key === 'username'): ?>
                    <small>Use 4–15 letters, numbers or underscores.<?= $type === 'hotel_managers' ? ' Start with a letter.' : '' ?></small>
                <?php elseif ($key === 'password'): ?>
                    <small><?= $editing ? "Leave both password fields blank to keep the current password. " : "" ?>Use at least 8 characters with uppercase and lowercase letters and a number.</small>
                <?php elseif ($key === 'travel_document'): ?>
                    <small><?= !empty($original["document_type"]) ? "A document is on file. Choose a file only to replace it. " : "" ?>PDF, JPG or PNG up to 2 MB.</small>
                <?php endif ?>
                <?php if (isset($errors[$key])): ?><span class="error"><?= esc($errors[$key]) ?></span><?php endif ?>
                </div>
            <?php endforeach ?>
        </fieldset>
        <?php endforeach ?>
        <div class="actions">
            <?php if ($editing): ?>
            <button type="submit">Save Changes</button>
            <a href="<?= esc($listUrl) ?>">Cancel</a>
            <?php else: ?>
            <button type="submit">Create <?= $tabs[$type] ?></button>
            <a href="?type=<?= $type ?>">Clear Form</a>
            <?php endif ?>
        </div>
    </form>
<?php adminFooter(); ?>
