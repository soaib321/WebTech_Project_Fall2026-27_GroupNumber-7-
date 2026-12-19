<?php require_once __DIR__ . '/../../Controller/AdminCreateUserController.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create User | WanderVista</title>
    <link rel="stylesheet" href="../Design/AdminCreateUser.css" />
    <script defer src="../JS/AdminCreateUser.js"></script>
</head>

<body>
    <header>
        <img src="../img/logo-mark.svg" alt="WanderVista logo" />
        <h1>WanderVista</h1>
    </header>
    <nav>
        <a href="../../../index.html">Home</a>
        <a href="AdminLogin.php">Admin Login</a>
        <a href="AdminRegistration.php">Admin Registration</a>
        <a aria-current="page" href="AdminCreateUser.php">Create User</a>
    </nav>
    <main>
        <?php if ($LoginMessage !== ''): ?>
            <p role="status"><?= htmlspecialchars($LoginMessage) ?></p>
        <?php endif; ?>
        <h2>Create a user account</h2>
        <p>Enter the details and type of account you want to create</p>
        <form method="post" onsubmit="event.stopImmediatePropagation()" autocomplete="off" novalidate>
            <fieldset>
                <legend>Personal and contact details</legend>
                <table>
                    <tr>
                        <td><label for="UserFullName">Full name</label></td>
                        <td><input id="UserFullName" name="UserFullName" placeholder="Enter full name" type="text" value="<?= htmlspecialchars($form['UserFullName']) ?>" />
                            <p id="NameError"><?= htmlspecialchars($errors['NameError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="UserEmail">Email</label></td>
                        <td><input id="UserEmail" name="UserEmail" placeholder="name@example.com" type="email" value="<?= htmlspecialchars($form['UserEmail']) ?>" />
                            <p id="EmailError"><?= htmlspecialchars($errors['EmailError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="UserPhone">Phone</label></td>
                        <td><input id="UserPhone" name="UserPhone" placeholder="e.g. +8801712345678" type="tel" value="<?= htmlspecialchars($form['UserPhone']) ?>" />
                            <p id="PhoneError"><?= htmlspecialchars($errors['PhoneError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><span>Gender</span></td>
                        <td>
                            <label><input name="UserGender" type="radio" value="Female"<?= $form['UserGender'] === 'Female' ? ' checked' : '' ?> /> Female</label>
                            <label><input name="UserGender" type="radio" value="Male"<?= $form['UserGender'] === 'Male' ? ' checked' : '' ?> /> Male</label>
                            <label><input name="UserGender" type="radio" value="Other"<?= $form['UserGender'] === 'Other' ? ' checked' : '' ?> /> Other</label>
                            <p id="GenderError"><?= htmlspecialchars($errors['GenderError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="UserNationality">Nationality</label></td>
                        <td><select id="UserNationality" name="UserNationality">
                            <option value="">-- Select nationality --</option>
                            <option value="Bangladeshi"<?= $form['UserNationality'] === 'Bangladeshi' ? ' selected' : '' ?>>Bangladeshi</option>
                            <option value="Indian"<?= $form['UserNationality'] === 'Indian' ? ' selected' : '' ?>>Indian</option>
                            <option value="Nepalese"<?= $form['UserNationality'] === 'Nepalese' ? ' selected' : '' ?>>Nepalese</option>
                            <option value="Pakistani"<?= $form['UserNationality'] === 'Pakistani' ? ' selected' : '' ?>>Pakistani</option>
                            <option value="Sri Lankan"<?= $form['UserNationality'] === 'Sri Lankan' ? ' selected' : '' ?>>Sri Lankan</option>
                            <option value="American"<?= $form['UserNationality'] === 'American' ? ' selected' : '' ?>>American</option>
                            <option value="British"<?= $form['UserNationality'] === 'British' ? ' selected' : '' ?>>British</option>
                            <option value="Canadian"<?= $form['UserNationality'] === 'Canadian' ? ' selected' : '' ?>>Canadian</option>
                            <option value="Australian"<?= $form['UserNationality'] === 'Australian' ? ' selected' : '' ?>>Australian</option>
                            <option value="Other"<?= $form['UserNationality'] === 'Other' ? ' selected' : '' ?>>Other</option>
                        </select>
                            <p id="NationalityError"><?= htmlspecialchars($errors['NationalityError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="UserDOB">Date of birth</label></td>
                        <td><input id="UserDOB" name="UserDOB" type="date" value="<?= htmlspecialchars($form['UserDOB']) ?>" />
                            <p class="hint">Used for traveler profiles and age-appropriate bookings.</p>
                            <p id="DOBError"><?= htmlspecialchars($errors['DOBError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="UserAddress">Home address</label></td>
                        <td><textarea id="UserAddress" name="UserAddress" placeholder="Street, city, and country" rows="3"><?= htmlspecialchars($form['UserAddress']) ?></textarea>
                            <p id="AddressError"><?= htmlspecialchars($errors['AddressError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="UserEmergency">Emergency contact</label></td>
                        <td><input id="UserEmergency" name="UserEmergency" placeholder="Optional phone number" type="tel" value="<?= htmlspecialchars($form['UserEmergency']) ?>" />
                            <p class="hint">Optional</p>
                            <p id="EmergencyError"><?= htmlspecialchars($errors['EmergencyError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="AssignedRole">Account type</label></td>
                        <td><select id="AssignedRole" name="AssignedRole">
                            <option value="">-- Select account type --</option>
                            <option value="Tourist"<?= $form['AssignedRole'] === 'Tourist' ? ' selected' : '' ?>>Traveler</option>
                            <option value="Tour Manager"<?= $form['AssignedRole'] === 'Tour Manager' ? ' selected' : '' ?>>Tour Manager</option>
                            <option value="Hotel Manager"<?= $form['AssignedRole'] === 'Hotel Manager' ? ' selected' : '' ?>>Hotel Manager</option>
                        </select>
                            <p id="RoleError"><?= htmlspecialchars($errors['RoleError'] ?? '') ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset id="TouristFields" hidden>
                <legend>Traveler preferences</legend>
                <table>
                    <tr>
                        <td><label for="TouristDestination">Preferred destination</label></td>
                        <td><select id="TouristDestination" name="TouristDestination">
                            <option value="">-- Select destination type --</option>
                            <option value="Beach"<?= $form['TouristDestination'] === 'Beach' ? ' selected' : '' ?>>Beach</option>
                            <option value="Hills"<?= $form['TouristDestination'] === 'Hills' ? ' selected' : '' ?>>Hills</option>
                            <option value="City"<?= $form['TouristDestination'] === 'City' ? ' selected' : '' ?>>City</option>
                            <option value="Heritage"<?= $form['TouristDestination'] === 'Heritage' ? ' selected' : '' ?>>Heritage</option>
                            <option value="Wildlife"<?= $form['TouristDestination'] === 'Wildlife' ? ' selected' : '' ?>>Wildlife</option>
                        </select>
                            <p id="TouristDestinationError"><?= htmlspecialchars($errors['TouristDestinationError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><span>Travel style</span></td>
                        <td>
                            <label><input name="TouristStyle" type="radio" value="Solo"<?= $form['TouristStyle'] === 'Solo' ? ' checked' : '' ?> /> Solo</label>
                            <label><input name="TouristStyle" type="radio" value="Family"<?= $form['TouristStyle'] === 'Family' ? ' checked' : '' ?> /> Family</label>
                            <label><input name="TouristStyle" type="radio" value="Group"<?= $form['TouristStyle'] === 'Group' ? ' checked' : '' ?> /> Group</label>
                            <p id="TouristStyleError"><?= htmlspecialchars($errors['TouristStyleError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="TouristBudget">Typical travel budget</label></td>
                        <td><select id="TouristBudget" name="TouristBudget">
                            <option value="">-- Select budget --</option>
                            <option value="Budget"<?= $form['TouristBudget'] === 'Budget' ? ' selected' : '' ?>>Budget</option>
                            <option value="Mid-range"<?= $form['TouristBudget'] === 'Mid-range' ? ' selected' : '' ?>>Mid-range</option>
                            <option value="Premium"<?= $form['TouristBudget'] === 'Premium' ? ' selected' : '' ?>>Premium</option>
                        </select>
                            <p id="TouristBudgetError"><?= htmlspecialchars($errors['TouristBudgetError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="TouristMembership">Membership tier (optional)</label></td>
                        <td><select id="TouristMembership" name="TouristMembership">
                            <option value="">-- Select membership --</option>
                            <option value="Standard"<?= $form['TouristMembership'] === 'Standard' ? ' selected' : '' ?>>Standard</option>
                            <option value="Silver"<?= $form['TouristMembership'] === 'Silver' ? ' selected' : '' ?>>Silver</option>
                            <option value="Gold"<?= $form['TouristMembership'] === 'Gold' ? ' selected' : '' ?>>Gold</option>
                        </select>
                            <p id="TouristMembershipError"><?= htmlspecialchars($errors['TouristMembershipError'] ?? '') ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset id="TourManagerFields" hidden>
                <legend>Tour manager details</legend>
                <table>
                    <tr>
                        <td><label for="TMSpecialization">Tour specialization</label></td>
                        <td><select id="TMSpecialization" name="TMSpecialization">
                            <option value="">-- Select specialization --</option>
                            <option value="Adventure"<?= $form['TMSpecialization'] === 'Adventure' ? ' selected' : '' ?>>Adventure</option>
                            <option value="Cultural"<?= $form['TMSpecialization'] === 'Cultural' ? ' selected' : '' ?>>Cultural</option>
                            <option value="Beach"<?= $form['TMSpecialization'] === 'Beach' ? ' selected' : '' ?>>Beach</option>
                            <option value="Wildlife"<?= $form['TMSpecialization'] === 'Wildlife' ? ' selected' : '' ?>>Wildlife</option>
                        </select>
                            <p id="TMSpecializationError"><?= htmlspecialchars($errors['TMSpecializationError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="TMExperience">Experience (years)</label></td>
                        <td><input id="TMExperience" name="TMExperience" min="0" max="50" placeholder="0 - 50" type="number" value="<?= htmlspecialchars($form['TMExperience']) ?>" />
                            <p id="TMExperienceError"><?= htmlspecialchars($errors['TMExperienceError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="TMLicense">Guide or operator license</label></td>
                        <td><input id="TMLicense" name="TMLicense" placeholder="Enter license number" type="text" value="<?= htmlspecialchars($form['TMLicense']) ?>" />
                            <p id="TMLicenseError"><?= htmlspecialchars($errors['TMLicenseError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><span>Languages</span></td>
                        <td>
                            <label><input name="TMLanguage[]" type="checkbox" value="Bangla"<?= is_array($_POST['TMLanguage'] ?? null) && in_array('Bangla', $_POST['TMLanguage'], true) ? ' checked' : '' ?> /> Bangla</label>
                            <label><input name="TMLanguage[]" type="checkbox" value="English"<?= is_array($_POST['TMLanguage'] ?? null) && in_array('English', $_POST['TMLanguage'], true) ? ' checked' : '' ?> /> English</label>
                            <label><input name="TMLanguage[]" type="checkbox" value="Hindi"<?= is_array($_POST['TMLanguage'] ?? null) && in_array('Hindi', $_POST['TMLanguage'], true) ? ' checked' : '' ?> /> Hindi</label>
                            <p id="TMLanguageError"><?= htmlspecialchars($errors['TMLanguageError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="TMMaxTours">Maximum active tours</label></td>
                        <td><input id="TMMaxTours" name="TMMaxTours" min="1" max="20" placeholder="1 - 20" type="number" value="<?= htmlspecialchars($form['TMMaxTours']) ?>" />
                            <p id="TMMaxToursError"><?= htmlspecialchars($errors['TMMaxToursError'] ?? '') ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset id="HotelManagerFields" hidden>
                <legend>Hotel manager details</legend>
                <table>
                    <tr>
                        <td><label for="HMHotelName">Hotel name</label></td>
                        <td><input id="HMHotelName" name="HMHotelName" placeholder="Enter hotel name" type="text" value="<?= htmlspecialchars($form['HMHotelName']) ?>" />
                            <p id="HMHotelNameError"><?= htmlspecialchars($errors['HMHotelNameError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="HMAddress">Hotel address</label></td>
                        <td><textarea id="HMAddress" name="HMAddress" placeholder="Street, city, and country" rows="3"><?= htmlspecialchars($form['HMAddress']) ?></textarea>
                            <p id="HMAddressError"><?= htmlspecialchars($errors['HMAddressError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="HMStars">Hotel rating</label></td>
                        <td><select id="HMStars" name="HMStars">
                            <option value="">-- Select rating --</option>
                            <option value="1"<?= $form['HMStars'] === '1' ? ' selected' : '' ?>>1 star</option>
                            <option value="2"<?= $form['HMStars'] === '2' ? ' selected' : '' ?>>2 stars</option>
                            <option value="3"<?= $form['HMStars'] === '3' ? ' selected' : '' ?>>3 stars</option>
                            <option value="4"<?= $form['HMStars'] === '4' ? ' selected' : '' ?>>4 stars</option>
                            <option value="5"<?= $form['HMStars'] === '5' ? ' selected' : '' ?>>5 stars</option>
                        </select>
                            <p id="HMStarsError"><?= htmlspecialchars($errors['HMStarsError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="HMRooms">Room capacity</label></td>
                        <td><input id="HMRooms" name="HMRooms" min="1" max="500" placeholder="Number of rooms" type="number" value="<?= htmlspecialchars($form['HMRooms']) ?>" />
                            <p id="HMRoomsError"><?= htmlspecialchars($errors['HMRoomsError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="HMLicense">Hotel license number</label></td>
                        <td><input id="HMLicense" name="HMLicense" placeholder="Enter license number" type="text" value="<?= htmlspecialchars($form['HMLicense']) ?>" />
                            <p id="HMLicenseError"><?= htmlspecialchars($errors['HMLicenseError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><span>Facilities</span></td>
                        <td>
                            <label><input name="HMFacility[]" type="checkbox" value="WiFi"<?= is_array($_POST['HMFacility'] ?? null) && in_array('WiFi', $_POST['HMFacility'], true) ? ' checked' : '' ?> /> Wi-Fi</label>
                            <label><input name="HMFacility[]" type="checkbox" value="Pool"<?= is_array($_POST['HMFacility'] ?? null) && in_array('Pool', $_POST['HMFacility'], true) ? ' checked' : '' ?> /> Pool</label>
                            <label><input name="HMFacility[]" type="checkbox" value="Parking"<?= is_array($_POST['HMFacility'] ?? null) && in_array('Parking', $_POST['HMFacility'], true) ? ' checked' : '' ?> /> Parking</label>
                            <label><input name="HMFacility[]" type="checkbox" value="Restaurant"<?= is_array($_POST['HMFacility'] ?? null) && in_array('Restaurant', $_POST['HMFacility'], true) ? ' checked' : '' ?> /> Restaurant</label>
                            <label><input name="HMFacility[]" type="checkbox" value="Spa"<?= is_array($_POST['HMFacility'] ?? null) && in_array('Spa', $_POST['HMFacility'], true) ? ' checked' : '' ?> /> Spa</label>
                            <p id="HMFacilityError"><?= htmlspecialchars($errors['HMFacilityError'] ?? '') ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Account setup</legend>
                <table>
                    <tr>
                        <td><label for="NewUserName">Username</label></td>
                        <td><input id="NewUserName" name="NewUserName" placeholder="4 - 15 letters, numbers, or underscores" type="text" value="<?= htmlspecialchars($form['NewUserName']) ?>" />
                            <p id="UserNameError"><?= htmlspecialchars($errors['UserNameError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="TempPassword">Temporary password</label></td>
                        <td><input id="TempPassword" name="TempPassword" placeholder="Set a temporary password" type="password" />
                            <p class="hint">At least 8 characters, including uppercase, lowercase, and a number.</p>
                            <p id="PasswordError"><?= htmlspecialchars($errors['PasswordError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="ConfirmTemp">Confirm password</label></td>
                        <td><input id="ConfirmTemp" name="ConfirmTemp" placeholder="Re-enter temporary password" type="password" />
                            <p id="ConfirmError"><?= htmlspecialchars($errors['ConfirmError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="AccountStatus">Account status</label></td>
                        <td><select id="AccountStatus" name="AccountStatus">
                            <option value="">-- Select status --</option>
                            <option value="Active"<?= $form['AccountStatus'] === 'Active' ? ' selected' : '' ?>>Active</option>
                            <option value="Pending"<?= $form['AccountStatus'] === 'Pending' ? ' selected' : '' ?>>Pending</option>
                            <option value="Suspended"<?= $form['AccountStatus'] === 'Suspended' ? ' selected' : '' ?>>Suspended</option>
                        </select>
                            <p id="StatusError"><?= htmlspecialchars($errors['StatusError'] ?? '') ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="Notes">Account note</label></td>
                        <td><textarea id="Notes" name="Notes" maxlength="200" placeholder="Reason for creating this account" rows="3"><?= htmlspecialchars($form['Notes']) ?></textarea>
                            <p class="hint">Optional, up to 200 characters.</p>
                            <p id="NotesError"><?= htmlspecialchars($errors['NotesError'] ?? '') ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>
            <p class="hint">Review contact details and role-specific information before creating the account.</p>
            <label><input id="Confirm" name="Confirm" type="checkbox"<?= $form['Confirm'] === 'on' ? ' checked' : '' ?> /> I confirm these details are correct.</label>
            <p id="ConfirmBoxError"><?= htmlspecialchars($errors['ConfirmBoxError'] ?? '') ?></p>
            <p aria-live="polite" id="ResultError"<?= isset($errors['ResultError']) ? '' : ' hidden' ?>><?= htmlspecialchars($errors['ResultError'] ?? '') ?></p>
            <p aria-live="polite" id="ResultSuccess"<?= $createdRole === '' ? ' hidden' : '' ?>><?php if ($createdRole !== ''): ?>Details validated for a <?= htmlspecialchars($createdRole) ?> account. No account or credentials were stored.<?php endif; ?></p>
            <input type="submit" value="Create User" />
            <input type="reset" value="Clear" />
        </form>
    </main>
    <footer>WanderVista | Travel Site</footer>
<?php if ($errors || $createdRole !== ''): ?>
    <script>
        window.addEventListener('load', function () {
            const errors = <?= json_encode($errors, JSON_HEX_TAG) ?>;
            for (const id in errors) {
                const message = document.getElementById(id);
                message.textContent = errors[id];
                message.hidden = false;
            }
            <?php if ($createdRole !== ''): ?>
            const success = document.getElementById('ResultSuccess');
            success.textContent = <?= json_encode('Details validated for a ' . $createdRole . ' account. No account or credentials were stored.', JSON_HEX_TAG) ?>;
            success.hidden = false;
            <?php endif; ?>
        });
    </script>
<?php endif; ?>
</body>

</html>
