<?php
if (!isset($editing)) exit;
if ($editing) {
    $controller = 'AdminUpdateUserController.php';
} else {
    $controller = 'AdminCreateUserController.php';
}
?>
<script defer src="../JS/AdminCheckUser.js"></script>
    <h2><?= $editing ? 'Update' : 'Create' ?> <?= $tabs[$type] ?> Account</h2>
    <?php if ($editing && $type === 'tourists' && !empty($original['document_type'])): ?>
    <p><a href="AdminManageUser.php?type=tourists&amp;document=<?= (int)$original['id'] ?>">Download travel document</a></p>
    <?php endif ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" id="accountToken" name="token" value="<?= esc($token) ?>">
        <?php if ($notice): ?><p role="status"><?= esc($notice) ?></p><?php endif ?>
        <?php if ($errors): ?>
        <p role="alert"><?= esc($errors['form'] ?? 'Check the highlighted fields.') ?> Re-enter any new passwords<?= $type === 'tourists' ? ' and reselect any document' : '' ?>.</p>
        <?php endif ?>
        <fieldset>
            <legend>Personal and contact details</legend>
            <div class="row">
                <label for="name">Full name</label>
                <div>
                    <input type="text" id="name" name="name"
                        value="<?= esc($values['name'] ?? '') ?>" maxlength="150" required>
                    <?php if (isset($errors['name'])): ?><span class="error"><?= esc($errors['name']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="email">Email address</label>
                <div>
                    <input type="email" id="email" name="email"
                        oninput="checkEmail('<?= $controller ?>')" aria-describedby="emailResponse"
                        value="<?= esc($values['email'] ?? '') ?>" maxlength="254" required>
                    <small class="error" role="status" id="emailResponse"><?= esc($errors['email'] ?? '') ?></small>
                </div>
            </div>
            <div class="row">
                <label for="phone">Phone number</label>
                <div>
                    <input type="tel" id="phone" name="phone"
                        value="<?= esc($values['phone'] ?? '') ?>" maxlength="32" required>
                    <?php if (isset($errors['phone'])): ?><span class="error"><?= esc($errors['phone']) ?></span><?php endif ?>
                </div>
            </div>
        </fieldset>
        <?php if ($type !== 'admins'): ?>
        <fieldset>
            <legend>Account details</legend>
            <div class="row">
                <label for="gender">Gender</label>
                <div>
                    <select id="gender" name="gender" required>
                        <option value="">Select an option</option>
                    <?php foreach (['Male','Female','Other'] as $option): ?>
                        <option <?= ($values['gender'] ?? '') === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                    <?php endforeach ?>
                    </select>
                    <?php if (isset($errors['gender'])): ?><span class="error"><?= esc($errors['gender']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="status">Account status</label>
                <div>
                    <select id="status" name="status" required>
                        <option value="">Select an option</option>
                    <?php foreach (['Active','Pending','Suspended'] as $option): ?>
                        <option <?= ($values['status'] ?? 'Active') === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                    <?php endforeach ?>
                    </select>
                    <?php if (isset($errors['status'])): ?><span class="error"><?= esc($errors['status']) ?></span><?php endif ?>
                </div>
            </div>
        </fieldset>
        <?php endif ?>
        <?php if ($type === 'tourists' || $type === 'tour_managers'): ?>
        <fieldset>
            <legend>Age</legend>
            <div class="row">
                <label for="age">Age</label>
                <div>
                    <input type="number" id="age" name="age"
                        value="<?= esc($values['age'] ?? '') ?>" min="<?= $type === 'tourists' ? 0 : 18 ?>" max="120" required>
                    <?php if (isset($errors['age'])): ?><span class="error"><?= esc($errors['age']) ?></span><?php endif ?>
                </div>
            </div>
        </fieldset>
        <?php endif ?>
        <?php if ($type === 'tourists'): ?>
        <fieldset>
            <legend>Travel details</legend>
            <div class="row">
                <label for="nationality">Nationality</label>
                <div>
                    <input type="text" id="nationality" name="nationality"
                        value="<?= esc($values['nationality'] ?? '') ?>" maxlength="50" required>
                    <?php if (isset($errors['nationality'])): ?><span class="error"><?= esc($errors['nationality']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="destination">Destination</label>
                <div>
                    <input type="text" id="destination" name="destination"
                        value="<?= esc($values['destination'] ?? '') ?>" maxlength="60" required>
                    <?php if (isset($errors['destination'])): ?><span class="error"><?= esc($errors['destination']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="address">Home address</label>
                <div>
                    <input type="text" id="address" name="address"
                        value="<?= esc($values['address'] ?? '') ?>" maxlength="65535" required>
                    <?php if (isset($errors['address'])): ?><span class="error"><?= esc($errors['address']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="emergency_phone">Emergency phone</label>
                <div>
                    <input type="tel" id="emergency_phone" name="emergency_phone"
                        value="<?= esc($values['emergency_phone'] ?? '') ?>" maxlength="32" required>
                    <?php if (isset($errors['emergency_phone'])): ?><span class="error"><?= esc($errors['emergency_phone']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <span>Interests</span>
                <div>
                    <?php foreach (['Adventure','Beach','Mountains','Nature'] as $option): ?>
                        <label><input type="checkbox" name="interests[]" value="<?= esc($option) ?>"
                            <?= in_array($option, $values['interests'] ?? [], true) ? 'checked' : '' ?>> <?= esc($option) ?></label>
                    <?php endforeach ?>
                    <?php if (isset($errors['interests'])): ?><span class="error"><?= esc($errors['interests']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="travel_document">Travel document (optional, PDF, JPG or PNG up to 2 MB)</label>
                <div>
                    <input type="file" id="travel_document" name="travel_document"
                        accept=".pdf,.jpg,.jpeg,.png">
                    <?php if ($editing): ?><small>Leave blank to keep the existing document.</small><?php endif ?>
                    <?php if (isset($errors['travel_document'])): ?><span class="error"><?= esc($errors['travel_document']) ?></span><?php endif ?>
                </div>
            </div>
        </fieldset>
        <?php endif ?>
        <?php if ($type === 'tour_managers'): ?>
        <fieldset>
            <legend>Tour assignments</legend>
            <div class="row">
                <label for="manager_id">Manager ID</label>
                <div>
                    <input type="text" id="manager_id" name="manager_id"
                        oninput="checkManagerID('<?= $controller ?>')" aria-describedby="manager_idResponse"
                        value="<?= esc($values['manager_id'] ?? '') ?>" maxlength="64" required>
                    <small class="error" role="status" id="manager_idResponse"><?= esc($errors['manager_id'] ?? '') ?></small>
                </div>
            </div>
            <div class="row">
                <label for="experience">Years of experience</label>
                <div>
                    <input type="number" id="experience" name="experience"
                        value="<?= esc($values['experience'] ?? '') ?>" min="0" max="120" required>
                    <?php if (isset($errors['experience'])): ?><span class="error"><?= esc($errors['experience']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="specialty">Tour specialty</label>
                <div>
                    <input type="text" id="specialty" name="specialty"
                        value="<?= esc($values['specialty'] ?? '') ?>" maxlength="50" required>
                    <?php if (isset($errors['specialty'])): ?><span class="error"><?= esc($errors['specialty']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="location">Base location</label>
                <div>
                    <input type="text" id="location" name="location"
                        value="<?= esc($values['location'] ?? '') ?>" maxlength="150" required>
                    <?php if (isset($errors['location'])): ?><span class="error"><?= esc($errors['location']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <span>Available days</span>
                <div>
                    <?php foreach (['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $option): ?>
                        <label><input type="checkbox" name="available_days[]" value="<?= esc($option) ?>"
                            <?= in_array($option, $values['available_days'] ?? [], true) ? 'checked' : '' ?>> <?= esc($option) ?></label>
                    <?php endforeach ?>
                    <?php if (isset($errors['available_days'])): ?><span class="error"><?= esc($errors['available_days']) ?></span><?php endif ?>
                </div>
            </div>
        </fieldset>
        <?php endif ?>
        <?php if ($type === 'hotel_managers'): ?>
        <fieldset>
            <legend>Hotel details</legend>
            <div class="row">
                <label for="dob">Date of birth</label>
                <div>
                    <input type="date" id="dob" name="dob"
                        value="<?= esc($values['dob'] ?? '') ?>" maxlength="10" required>
                    <?php if (isset($errors['dob'])): ?><span class="error"><?= esc($errors['dob']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="hotel_name">Hotel name</label>
                <div>
                    <input type="text" id="hotel_name" name="hotel_name"
                        value="<?= esc($values['hotel_name'] ?? '') ?>" maxlength="150" required>
                    <?php if (isset($errors['hotel_name'])): ?><span class="error"><?= esc($errors['hotel_name']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="hotel_type">Hotel type</label>
                <div>
                    <select id="hotel_type" name="hotel_type" required>
                        <option value="">Select an option</option>
                    <?php foreach (['Hotel','Resort','Guest House','Boutique Hotel'] as $option): ?>
                        <option <?= ($values['hotel_type'] ?? '') === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                    <?php endforeach ?>
                    </select>
                    <?php if (isset($errors['hotel_type'])): ?><span class="error"><?= esc($errors['hotel_type']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="address">Hotel address</label>
                <div>
                    <input type="text" id="address" name="address"
                        value="<?= esc($values['address'] ?? '') ?>" maxlength="65535" required>
                    <?php if (isset($errors['address'])): ?><span class="error"><?= esc($errors['address']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="city">City</label>
                <div>
                    <input type="text" id="city" name="city"
                        value="<?= esc($values['city'] ?? '') ?>" maxlength="100" required>
                    <?php if (isset($errors['city'])): ?><span class="error"><?= esc($errors['city']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="rooms">Number of rooms</label>
                <div>
                    <input type="number" id="rooms" name="rooms"
                        value="<?= esc($values['rooms'] ?? '') ?>" min="1" max="10000" required>
                    <?php if (isset($errors['rooms'])): ?><span class="error"><?= esc($errors['rooms']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="website">Website (optional)</label>
                <div>
                    <input type="url" id="website" name="website"
                        value="<?= esc($values['website'] ?? '') ?>" maxlength="65535">
                    <?php if (isset($errors['website'])): ?><span class="error"><?= esc($errors['website']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="position">Position</label>
                <div>
                    <select id="position" name="position" required>
                        <option value="">Select an option</option>
                    <?php foreach (['General Manager','Assistant Manager','Hotel Manager','Operations Manager'] as $option): ?>
                        <option <?= ($values['position'] ?? '') === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                    <?php endforeach ?>
                    </select>
                    <?php if (isset($errors['position'])): ?><span class="error"><?= esc($errors['position']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="experience">Years of experience</label>
                <div>
                    <input type="number" id="experience" name="experience"
                        value="<?= esc($values['experience'] ?? '') ?>" min="0" max="40" required>
                    <?php if (isset($errors['experience'])): ?><span class="error"><?= esc($errors['experience']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="license">License (HL123456)</label>
                <div>
                    <input type="text" id="license" name="license"
                        value="<?= esc($values['license'] ?? '') ?>" maxlength="30" required>
                    <?php if (isset($errors['license'])): ?><span class="error"><?= esc($errors['license']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="business_reg">Business registration (BR123456)</label>
                <div>
                    <input type="text" id="business_reg" name="business_reg"
                        value="<?= esc($values['business_reg'] ?? '') ?>" maxlength="30" required>
                    <?php if (isset($errors['business_reg'])): ?><span class="error"><?= esc($errors['business_reg']) ?></span><?php endif ?>
                </div>
            </div>
        </fieldset>
        <?php endif ?>
        <?php if ($type === 'admins'): ?>
        <fieldset>
            <legend>Admin access</legend>
            <div class="row">
                <label for="admin_code">Admin ID (ADM-1234)</label>
                <div>
                    <input type="text" id="admin_code" name="admin_code"
                        oninput="checkAdminID('<?= $controller ?>')" aria-describedby="admin_codeResponse"
                        value="<?= esc($values['admin_code'] ?? '') ?>" maxlength="8" required>
                    <small class="error" role="status" id="admin_codeResponse"><?= esc($errors['admin_code'] ?? '') ?></small>
                </div>
            </div>
            <div class="row">
                <label for="role">Admin role</label>
                <div>
                    <select id="role" name="role" required>
                        <option value="">Select an option</option>
                    <?php foreach (['Super Admin','Tour Operations Admin','Hotel & Booking Admin'] as $option): ?>
                        <option <?= ($values['role'] ?? '') === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                    <?php endforeach ?>
                    </select>
                    <?php if (isset($errors['role'])): ?><span class="error"><?= esc($errors['role']) ?></span><?php endif ?>
                </div>
            </div>
        </fieldset>
        <?php endif ?>
        <fieldset>
            <legend>Sign-in details</legend>
            <div class="row">
                <label for="username">Username</label>
                <div>
                    <input type="text" id="username" name="username"
                        value="<?= esc($values['username'] ?? '') ?>" maxlength="15" oninput="checkUser('<?= $controller ?>')" aria-describedby="userresponse" required>
                    <small id="userresponse" role="status" class="error"><?= esc($errors['username'] ?? '') ?></small>
                </div>
            </div>
            <div class="row">
                <label for="password">Password</label>
                <div>
                    <input type="password" id="password" name="password"
                        minlength="8" maxlength="72" <?= $editing ? '' : 'required' ?>>
                    <small><?= $editing ? "Leave both password fields blank to keep the password. " : "" ?>Use 8–72 bytes including uppercase, lowercase and a digit.</small>
                    <?php if (isset($errors['password'])): ?><span class="error"><?= esc($errors['password']) ?></span><?php endif ?>
                </div>
            </div>
            <div class="row">
                <label for="confirm">Confirm password</label>
                <div>
                    <input type="password" id="confirm" name="confirm"
                        minlength="8" maxlength="72" <?= $editing ? '' : 'required' ?>>
                    <?php if (isset($errors['confirm'])): ?><span class="error"><?= esc($errors['confirm']) ?></span><?php endif ?>
                </div>
            </div>
        </fieldset>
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
