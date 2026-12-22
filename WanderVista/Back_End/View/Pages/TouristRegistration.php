<?php
require_once __DIR__ . "/../../Controller/TouristRegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/TouristRegistration.css">
    <script src="../JS/TouristRegistration.js" defer></script>
    <script src="../JS/checkTouristUser.js" defer></script>
    <title>Tourist Registration | WanderVista</title>
</head>

<body>
    <div class="container">

        <header class="top">
            <a class="brand" href="../../../index.html">
                <img src="../img/wandervista-logo.png" alt="WanderVista Logo">
                <span>WanderVista</span>
            </a>
            <nav class="topnav">
                <a href="../../../index.html">Home</a>
            </nav>
        </header>

        <div class="header">
            <h1>Tourist Registration</h1>
            <p>Fill in the form below to register.</p>
        </div>

        <form method="post" action="" enctype="multipart/form-data" onsubmit="return validateTouristForm()" onreset="clearAllErrors()" novalidate>

            <fieldset>
                <legend>Tourist Personal Information</legend>
                <table>
                    <tr>
                        <td><label for="TouristName">Tourist Name:</label></td>
                        <td>
                            <input type="text" id="TouristName" name="TouristName" placeholder="Enter full name" value="<?php echo htmlspecialchars($Name); ?>">
                            <p class="error" id="NameError"><?php echo $NameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="TouristAge">Age:</label></td>
                        <td>
                            <input type="number" id="TouristAge" name="TouristAge" min="0" max="120" placeholder="0 - 120" value="<?php echo htmlspecialchars($Age); ?>">
                            <p class="error" id="AgeError"><?php echo $AgeError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="TouristEmail">Email:</label></td>
                        <td>
                            <input type="email" id="TouristEmail" name="TouristEmail" placeholder="Enter email" value="<?php echo htmlspecialchars($Email); ?>" oninput="checkEmail()">
                            <p class="error" id="EmailError"><?php echo $EmailError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="TouristPhone">Phone:</label></td>
                        <td>
                            <input type="tel" id="TouristPhone" name="TouristPhone" placeholder="e.g. 01712345678" value="<?php echo htmlspecialchars($Phone); ?>">
                            <p class="error" id="PhoneError"><?php echo $PhoneError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label>Gender:</label></td>
                        <td>
                            <input type="radio" name="gender" value="Male" <?php if($Gender == "Male") echo "checked"; ?>> Male
                            <input type="radio" name="gender" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female
                            <input type="radio" name="gender" value="Other" <?php if($Gender == "Other") echo "checked"; ?>> Other
                            <p class="error" id="GenderError"><?php echo $GenderError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Destination">Preferred Destination:</label></td>
                        <td>
                            <select id="Destination" name="Destination">
                                <option value="">-- Select Preferred Destination --</option>
                                <option value="Cox's Bazar" <?php if($Destination == "Cox's Bazar") echo "selected"; ?>>Cox's Bazar</option>
                                <option value="Sajek" <?php if($Destination == "Sajek") echo "selected"; ?>>Sajek Valley</option>
                                <option value="Sylhet" <?php if($Destination == "Sylhet") echo "selected"; ?>>Sylhet</option>
                                <option value="Bandarban" <?php if($Destination == "Bandarban") echo "selected"; ?>>Bandarban</option>
                                <option value="Saint Martin" <?php if($Destination == "Saint Martin") echo "selected"; ?>>Saint Martin</option>
                            </select>
                            <p class="error" id="DestinationError"><?php echo $DestinationError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Address">Address:</label></td>
                        <td>
                            <textarea id="Address" name="Address" placeholder="Enter your address" style="resize:none;"><?php echo htmlspecialchars($Address); ?></textarea>
                            <p class="error" id="AddressError"><?php echo $AddressError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Nationality">Nationality:</label></td>
                        <td>
                            <select id="Nationality" name="Nationality">
                                <option value="">-- Select Nationality --</option>
                                <option value="Bangladesh" <?php if($Nationality == "Bangladesh") echo "selected"; ?>>Bangladesh</option>
                                <option value="USA" <?php if($Nationality == "USA") echo "selected"; ?>>USA</option>
                                <option value="UK" <?php if($Nationality == "UK") echo "selected"; ?>>UK</option>
                                <option value="Canada" <?php if($Nationality == "Canada") echo "selected"; ?>>Canada</option>
                            </select>
                            <p class="error" id="NationalityError"><?php echo $NationalityError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Travel Preferences</legend>
                <table>
                    <tr>
                        <td><label>Travel Interests:</label></td>
                        <td>
                            <input type="checkbox" name="interest[]" value="Adventure" <?php if(is_array($Interest) && in_array("Adventure", $Interest)) echo "checked"; ?>> Adventure
                            <input type="checkbox" name="interest[]" value="Beach" <?php if(is_array($Interest) && in_array("Beach", $Interest)) echo "checked"; ?>> Beach
                            <input type="checkbox" name="interest[]" value="Mountains" <?php if(is_array($Interest) && in_array("Mountains", $Interest)) echo "checked"; ?>> Mountains
                            <input type="checkbox" name="interest[]" value="Nature" <?php if(is_array($Interest) && in_array("Nature", $Interest)) echo "checked"; ?>> Nature

                            <p class="error" id="InterestError"><?php echo $InterestError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="EmergencyPhone">Emergency Contact:</label></td>
                        <td>
                            <input type="tel" id="EmergencyPhone" name="EmergencyPhone" placeholder="e.g. 01812345678" value="<?php echo htmlspecialchars($EmergencyPhone); ?>">
                            <p class="error" id="EmergencyError"><?php echo $EmergencyError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="TravelDocument">Travel Document (optional):</label></td>
                        <td>
                            <input type="file" id="TravelDocument" name="TravelDocument" accept=".pdf,.jpg,.jpeg,.png">
                            <p class="hint">PDF, JPG or PNG, up to 2 MB</p>
                            <p class="error" id="FileError"><?php echo $FileError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>User Profile</legend>
                <table>
                    <tr>
                        <td><label for="UserName">Username:</label></td>
                        <td>
                            <input type="text" id="UserName" name="username" placeholder="4 - 15 characters" value="<?php echo htmlspecialchars($UserName); ?>" oninput="checkUser()">
                            <p class="error" id="UserNameError"><?php echo $UserNameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Password">Password:</label></td>
                        <td>
                            <input type="password" id="Password" name="password" placeholder="Enter password">
                            <p class="hint">At least 8 characters with uppercase, lowercase, a number and a special character.</p>
                            <p class="error" id="PasswordError"><?php echo $PasswordError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="ConfirmPassword">Confirm Password:</label></td>
                        <td>
                            <input type="password" id="ConfirmPassword" name="ConfirmPassword" placeholder="Re-enter password">
                            <p class="error" id="ConfirmError"><?php echo $ConfirmError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <p id="ResultText"><?php echo $ResultText; ?></p>

            <a class="login-after" href="TouristLogin.php" id="LoginAfterRegister" style="display:none;">
                Continue to Login
            </a>

            <p class="hint">Already registered? <a href="TouristLogin.php">Login here</a></p>

            <input class="form-button" id="submit" type="submit" value="Register">
            <input class="form-button" id="reset" type="reset" value="Reset">

        </form>

        <footer class="footer">
            WanderVista | Offline educational project | HTML, CSS and JavaScript
        </footer>

    </div>
</body>
</html>