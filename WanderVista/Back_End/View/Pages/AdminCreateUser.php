<?php
require_once __DIR__ . '/../../Controller/AdminCreateUserController.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create User | WanderVista</title>
    <link rel="stylesheet" href="../Design/AdminWorkspace.css">
    <script defer src="../JS/AdminCreateUser.js"></script>
    <script defer src="../JS/AdminCheckUser.js"></script>
</head>
<body>
<header><img src="../img/logo-mark.svg" alt=""><h1>WanderVista</h1></header>
<nav aria-label="Administration">
    <a href="AdminDashboard.php">Dashboard</a>
    <a href="AdminCreateUser.php?type=<?php echo $type ?>" aria-current="page">Create User</a>
    <a href="AdminManageUser.php?type=<?php echo $type ?>">Manage Users</a>
    <a href="AdminProfile.php">My Account</a>
    <form method="post" action="../../Controller/AdminLogoutController.php">
        <button name="admin_logout" value="1">Logout</button>
    </form>
</nav>
<main class="panel">
<div class="types" role="group" aria-label="Account type">
    <a href="?type=tourists" <?php if ($type === 'tourists') echo 'aria-current="page"'; ?>>Tourist</a>
    <a href="?type=tour_managers" <?php if ($type === 'tour_managers') echo 'aria-current="page"'; ?>>Tour Manager</a>
    <a href="?type=hotel_managers" <?php if ($type === 'hotel_managers') echo 'aria-current="page"'; ?>>Hotel Manager</a>
    <a href="?type=admins" <?php if ($type === 'admins') echo 'aria-current="page"'; ?>>Admin</a>
</div>
    <h2>Create <?php echo $tabs[$type] ?> Account</h2>
    <form method="post" enctype="multipart/form-data">
        <?php if ($notice) { ?><p role="status"><?php echo htmlspecialchars($notice) ?></p><?php } ?>
        <?php if ($errors) { ?>
        <p role="alert"><?php echo htmlspecialchars($errors['form'] ?? 'Check the highlighted fields.') ?> Re-enter any new passwords<?php echo $type === 'tourists' ? ' and reselect any document' : '' ?>.</p>
        <?php } ?>
        <fieldset>
            <legend>Personal and contact details</legend>
            <div class="row">
                <label for="name">Full name</label>
                <div>
                    <input type="text" id="name" name="name"
                        value="<?php echo htmlspecialchars($values['name'] ?? '') ?>" maxlength="150" required>
                    <?php if (isset($errors['name'])) { ?><span class="error"><?php echo htmlspecialchars($errors['name']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="email">Email address</label>
                <div>
                    <input type="email" id="email" name="email"
                        oninput="checkEmail('AdminCreateUserController.php')" aria-describedby="emailResponse"
                        value="<?php echo htmlspecialchars($values['email'] ?? '') ?>" maxlength="254" required>
                    <small class="error" role="status" id="emailResponse"><?php echo htmlspecialchars($errors['email'] ?? '') ?></small>
                </div>
            </div>
            <div class="row">
                <label for="phone">Phone number</label>
                <div>
                    <input type="tel" id="phone" name="phone"
                        value="<?php echo htmlspecialchars($values['phone'] ?? '') ?>" maxlength="32" required>
                    <?php if (isset($errors['phone'])) { ?><span class="error"><?php echo htmlspecialchars($errors['phone']) ?></span><?php } ?>
                </div>
            </div>
        </fieldset>
        <?php if ($type !== 'admins') { ?>
        <fieldset>
            <legend>Account details</legend>
            <div class="row">
                <label for="gender">Gender</label>
                <div>
                    <select id="gender" name="gender" required>
                        <option value="">Select an option</option>
                    <option value="Male" <?php if (($values['gender'] ?? '') === 'Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if (($values['gender'] ?? '') === 'Female') echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if (($values['gender'] ?? '') === 'Other') echo 'selected'; ?>>Other</option>
                    </select>
                    <?php if (isset($errors['gender'])) { ?><span class="error"><?php echo htmlspecialchars($errors['gender']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="status">Account status</label>
                <div>
                    <select id="status" name="status" required>
                        <option value="">Select an option</option>
                    <option value="Active" <?php if (($values['status'] ?? 'Active') === 'Active') echo 'selected'; ?>>Active</option>
                    <option value="Pending" <?php if (($values['status'] ?? 'Active') === 'Pending') echo 'selected'; ?>>Pending</option>
                    <option value="Suspended" <?php if (($values['status'] ?? 'Active') === 'Suspended') echo 'selected'; ?>>Suspended</option>
                    </select>
                    <?php if (isset($errors['status'])) { ?><span class="error"><?php echo htmlspecialchars($errors['status']) ?></span><?php } ?>
                </div>
            </div>
        </fieldset>
        <?php } ?>
        <?php if ($type === 'tourists' || $type === 'tour_managers') { ?>
        <fieldset>
            <legend>Age</legend>
            <div class="row">
                <label for="age">Age</label>
                <div>
                    <input type="number" id="age" name="age"
                        value="<?php echo htmlspecialchars($values['age'] ?? '') ?>" min="<?php echo $type === 'tourists' ? 0 : 18 ?>" max="120" required>
                    <?php if (isset($errors['age'])) { ?><span class="error"><?php echo htmlspecialchars($errors['age']) ?></span><?php } ?>
                </div>
            </div>
        </fieldset>
        <?php } ?>
        <?php if ($type === 'tourists') { ?>
        <fieldset>
            <legend>Travel details</legend>
            <div class="row">
                <label for="nationality">Nationality</label>
                <div>
                    <input type="text" id="nationality" name="nationality"
                        value="<?php echo htmlspecialchars($values['nationality'] ?? '') ?>" maxlength="50" required>
                    <?php if (isset($errors['nationality'])) { ?><span class="error"><?php echo htmlspecialchars($errors['nationality']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="destination">Destination</label>
                <div>
                    <input type="text" id="destination" name="destination"
                        value="<?php echo htmlspecialchars($values['destination'] ?? '') ?>" maxlength="60" required>
                    <?php if (isset($errors['destination'])) { ?><span class="error"><?php echo htmlspecialchars($errors['destination']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="address">Home address</label>
                <div>
                    <input type="text" id="address" name="address"
                        value="<?php echo htmlspecialchars($values['address'] ?? '') ?>" maxlength="65535" required>
                    <?php if (isset($errors['address'])) { ?><span class="error"><?php echo htmlspecialchars($errors['address']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="emergency_phone">Emergency phone</label>
                <div>
                    <input type="tel" id="emergency_phone" name="emergency_phone"
                        value="<?php echo htmlspecialchars($values['emergency_phone'] ?? '') ?>" maxlength="32" required>
                    <?php if (isset($errors['emergency_phone'])) { ?><span class="error"><?php echo htmlspecialchars($errors['emergency_phone']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <span>Interests</span>
                <div>
                    <label><input type="checkbox" name="interests[]" value="Adventure"
                        <?php if (in_array('Adventure', $values['interests'] ?? [])) echo 'checked'; ?>> Adventure</label>
                    <label><input type="checkbox" name="interests[]" value="Beach"
                        <?php if (in_array('Beach', $values['interests'] ?? [])) echo 'checked'; ?>> Beach</label>
                    <label><input type="checkbox" name="interests[]" value="Mountains"
                        <?php if (in_array('Mountains', $values['interests'] ?? [])) echo 'checked'; ?>> Mountains</label>
                    <label><input type="checkbox" name="interests[]" value="Nature"
                        <?php if (in_array('Nature', $values['interests'] ?? [])) echo 'checked'; ?>> Nature</label>
                    <?php if (isset($errors['interests'])) { ?><span class="error"><?php echo htmlspecialchars($errors['interests']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="travel_document">Travel document (optional, PDF, JPG or PNG up to 2 MB)</label>
                <div>
                    <input type="file" id="travel_document" onchange="checkDocument()" name="travel_document"
                        accept=".pdf,.jpg,.jpeg,.png">
                    
                    <?php if (isset($errors['travel_document'])) { ?><span class="error"><?php echo htmlspecialchars($errors['travel_document']) ?></span><?php } ?>
                </div>
            </div>
        </fieldset>
        <?php } ?>
        <?php if ($type === 'tour_managers') { ?>
        <fieldset>
            <legend>Tour assignments</legend>
            <div class="row">
                <label for="manager_id">Manager ID</label>
                <div>
                    <input type="text" id="manager_id" name="manager_id"
                        oninput="checkManagerID('AdminCreateUserController.php')" aria-describedby="manager_idResponse"
                        value="<?php echo htmlspecialchars($values['manager_id'] ?? '') ?>" maxlength="64" required>
                    <small class="error" role="status" id="manager_idResponse"><?php echo htmlspecialchars($errors['manager_id'] ?? '') ?></small>
                </div>
            </div>
            <div class="row">
                <label for="experience">Years of experience</label>
                <div>
                    <input type="number" id="experience" name="experience"
                        value="<?php echo htmlspecialchars($values['experience'] ?? '') ?>" min="0" max="120" required>
                    <?php if (isset($errors['experience'])) { ?><span class="error"><?php echo htmlspecialchars($errors['experience']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="specialty">Tour specialty</label>
                <div>
                    <input type="text" id="specialty" name="specialty"
                        value="<?php echo htmlspecialchars($values['specialty'] ?? '') ?>" maxlength="50" required>
                    <?php if (isset($errors['specialty'])) { ?><span class="error"><?php echo htmlspecialchars($errors['specialty']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="location">Base location</label>
                <div>
                    <input type="text" id="location" name="location"
                        value="<?php echo htmlspecialchars($values['location'] ?? '') ?>" maxlength="150" required>
                    <?php if (isset($errors['location'])) { ?><span class="error"><?php echo htmlspecialchars($errors['location']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <span>Available days</span>
                <div>
                    <label><input type="checkbox" name="available_days[]" value="Sunday"
                        <?php if (in_array('Sunday', $values['available_days'] ?? [])) echo 'checked'; ?>> Sunday</label>
                    <label><input type="checkbox" name="available_days[]" value="Monday"
                        <?php if (in_array('Monday', $values['available_days'] ?? [])) echo 'checked'; ?>> Monday</label>
                    <label><input type="checkbox" name="available_days[]" value="Tuesday"
                        <?php if (in_array('Tuesday', $values['available_days'] ?? [])) echo 'checked'; ?>> Tuesday</label>
                    <label><input type="checkbox" name="available_days[]" value="Wednesday"
                        <?php if (in_array('Wednesday', $values['available_days'] ?? [])) echo 'checked'; ?>> Wednesday</label>
                    <label><input type="checkbox" name="available_days[]" value="Thursday"
                        <?php if (in_array('Thursday', $values['available_days'] ?? [])) echo 'checked'; ?>> Thursday</label>
                    <label><input type="checkbox" name="available_days[]" value="Friday"
                        <?php if (in_array('Friday', $values['available_days'] ?? [])) echo 'checked'; ?>> Friday</label>
                    <label><input type="checkbox" name="available_days[]" value="Saturday"
                        <?php if (in_array('Saturday', $values['available_days'] ?? [])) echo 'checked'; ?>> Saturday</label>
                    <?php if (isset($errors['available_days'])) { ?><span class="error"><?php echo htmlspecialchars($errors['available_days']) ?></span><?php } ?>
                </div>
            </div>
        </fieldset>
        <?php } ?>
        <?php if ($type === 'hotel_managers') { ?>
        <fieldset>
            <legend>Hotel details</legend>
            <div class="row">
                <label for="dob">Date of birth</label>
                <div>
                    <input type="date" id="dob" name="dob"
                        value="<?php echo htmlspecialchars($values['dob'] ?? '') ?>" maxlength="10" required>
                    <?php if (isset($errors['dob'])) { ?><span class="error"><?php echo htmlspecialchars($errors['dob']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="hotel_name">Hotel name</label>
                <div>
                    <input type="text" id="hotel_name" name="hotel_name"
                        value="<?php echo htmlspecialchars($values['hotel_name'] ?? '') ?>" maxlength="150" required>
                    <?php if (isset($errors['hotel_name'])) { ?><span class="error"><?php echo htmlspecialchars($errors['hotel_name']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="hotel_type">Hotel type</label>
                <div>
                    <select id="hotel_type" name="hotel_type" required>
                        <option value="">Select an option</option>
                    <option value="Hotel" <?php if (($values['hotel_type'] ?? '') === 'Hotel') echo 'selected'; ?>>Hotel</option>
                    <option value="Resort" <?php if (($values['hotel_type'] ?? '') === 'Resort') echo 'selected'; ?>>Resort</option>
                    <option value="Guest House" <?php if (($values['hotel_type'] ?? '') === 'Guest House') echo 'selected'; ?>>Guest House</option>
                    <option value="Boutique Hotel" <?php if (($values['hotel_type'] ?? '') === 'Boutique Hotel') echo 'selected'; ?>>Boutique Hotel</option>
                    </select>
                    <?php if (isset($errors['hotel_type'])) { ?><span class="error"><?php echo htmlspecialchars($errors['hotel_type']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="address">Hotel address</label>
                <div>
                    <input type="text" id="address" name="address"
                        value="<?php echo htmlspecialchars($values['address'] ?? '') ?>" maxlength="65535" required>
                    <?php if (isset($errors['address'])) { ?><span class="error"><?php echo htmlspecialchars($errors['address']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="city">City</label>
                <div>
                    <input type="text" id="city" name="city"
                        value="<?php echo htmlspecialchars($values['city'] ?? '') ?>" maxlength="100" required>
                    <?php if (isset($errors['city'])) { ?><span class="error"><?php echo htmlspecialchars($errors['city']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="rooms">Number of rooms</label>
                <div>
                    <input type="number" id="rooms" name="rooms"
                        value="<?php echo htmlspecialchars($values['rooms'] ?? '') ?>" min="1" max="10000" required>
                    <?php if (isset($errors['rooms'])) { ?><span class="error"><?php echo htmlspecialchars($errors['rooms']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="website">Website (optional)</label>
                <div>
                    <input type="url" id="website" name="website"
                        value="<?php echo htmlspecialchars($values['website'] ?? '') ?>" maxlength="65535">
                    <?php if (isset($errors['website'])) { ?><span class="error"><?php echo htmlspecialchars($errors['website']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="position">Position</label>
                <div>
                    <select id="position" name="position" required>
                        <option value="">Select an option</option>
                    <option value="General Manager" <?php if (($values['position'] ?? '') === 'General Manager') echo 'selected'; ?>>General Manager</option>
                    <option value="Assistant Manager" <?php if (($values['position'] ?? '') === 'Assistant Manager') echo 'selected'; ?>>Assistant Manager</option>
                    <option value="Hotel Manager" <?php if (($values['position'] ?? '') === 'Hotel Manager') echo 'selected'; ?>>Hotel Manager</option>
                    <option value="Operations Manager" <?php if (($values['position'] ?? '') === 'Operations Manager') echo 'selected'; ?>>Operations Manager</option>
                    </select>
                    <?php if (isset($errors['position'])) { ?><span class="error"><?php echo htmlspecialchars($errors['position']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="experience">Years of experience</label>
                <div>
                    <input type="number" id="experience" name="experience"
                        value="<?php echo htmlspecialchars($values['experience'] ?? '') ?>" min="0" max="40" required>
                    <?php if (isset($errors['experience'])) { ?><span class="error"><?php echo htmlspecialchars($errors['experience']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="license">License (HL123456)</label>
                <div>
                    <input type="text" id="license" name="license"
                        value="<?php echo htmlspecialchars($values['license'] ?? '') ?>" maxlength="30" required>
                    <?php if (isset($errors['license'])) { ?><span class="error"><?php echo htmlspecialchars($errors['license']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="business_reg">Business registration (BR123456)</label>
                <div>
                    <input type="text" id="business_reg" name="business_reg"
                        value="<?php echo htmlspecialchars($values['business_reg'] ?? '') ?>" maxlength="30" required>
                    <?php if (isset($errors['business_reg'])) { ?><span class="error"><?php echo htmlspecialchars($errors['business_reg']) ?></span><?php } ?>
                </div>
            </div>
        </fieldset>
        <?php } ?>
        <?php if ($type === 'admins') { ?>
        <fieldset>
            <legend>Admin access</legend>
            <div class="row">
                <label for="admin_code">Admin ID (ADM-1234)</label>
                <div>
                    <input type="text" id="admin_code" name="admin_code"
                        oninput="checkAdminID('AdminCreateUserController.php')" aria-describedby="admin_codeResponse"
                        value="<?php echo htmlspecialchars($values['admin_code'] ?? '') ?>" maxlength="8" required>
                    <small class="error" role="status" id="admin_codeResponse"><?php echo htmlspecialchars($errors['admin_code'] ?? '') ?></small>
                </div>
            </div>
            <div class="row">
                <label for="role">Admin role</label>
                <div>
                    <select id="role" name="role" required>
                        <option value="">Select an option</option>
                    <option value="Super Admin" <?php if (($values['role'] ?? '') === 'Super Admin') echo 'selected'; ?>>Super Admin</option>
                    <option value="Tour Operations Admin" <?php if (($values['role'] ?? '') === 'Tour Operations Admin') echo 'selected'; ?>>Tour Operations Admin</option>
                    <option value="Hotel &amp; Booking Admin" <?php if (($values['role'] ?? '') === 'Hotel & Booking Admin') echo 'selected'; ?>>Hotel &amp; Booking Admin</option>
                    </select>
                    <?php if (isset($errors['role'])) { ?><span class="error"><?php echo htmlspecialchars($errors['role']) ?></span><?php } ?>
                </div>
            </div>
        </fieldset>
        <?php } ?>
        <fieldset>
            <legend>Sign-in details</legend>
            <div class="row">
                <label for="username">Username</label>
                <div>
                    <input type="text" id="username" name="username"
                        value="<?php echo htmlspecialchars($values['username'] ?? '') ?>" maxlength="15" oninput="checkUser('AdminCreateUserController.php')" aria-describedby="userresponse" required>
                    <small id="userresponse" role="status" class="error"><?php echo htmlspecialchars($errors['username'] ?? '') ?></small>
                </div>
            </div>
            <div class="row">
                <label for="password">Password</label>
                <div>
                    <input type="password" id="password" oninput="checkPasswords()" name="password"
                        minlength="8" maxlength="72" required>
                    <small>Use 8–72 bytes including uppercase, lowercase and a digit.</small>
                    <?php if (isset($errors['password'])) { ?><span class="error"><?php echo htmlspecialchars($errors['password']) ?></span><?php } ?>
                </div>
            </div>
            <div class="row">
                <label for="confirm">Confirm password</label>
                <div>
                    <input type="password" id="confirm" oninput="checkPasswords()" name="confirm"
                        minlength="8" maxlength="72" required>
                    <?php if (isset($errors['confirm'])) { ?><span class="error"><?php echo htmlspecialchars($errors['confirm']) ?></span><?php } ?>
                </div>
            </div>
        </fieldset>
        <div class="actions">
            <button type="submit">Create <?php echo $tabs[$type] ?></button>
            <a href="?type=<?php echo $type ?>">Clear Form</a>
        </div>
    </form>
</main>
<footer>WanderVista | Travel Site</footer>
</body>
</html>
