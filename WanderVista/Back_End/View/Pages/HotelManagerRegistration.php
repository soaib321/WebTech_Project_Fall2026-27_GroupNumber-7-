<?php include "../../Controller/HotelManagerRegistrationController.php"; ?>

<!DOCTYPE html>
<html lang="en-US">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Hotel Manager Registration | WanderVista</title>

        <link rel="stylesheet" href="../Design/hotelManager.css">
        <link rel="stylesheet" href="../Design/Registration.css">

<script src="../JS/main.js" ></script>
<script src="../JS/validation1.js" ></script>
<script src="../JS/hotelManager.js"></script>
<script src="../JS/checkHotelManager.js"></script>
    </head>

    <body class="hotelManager">

<!-- <img src="../images/hot-back.jpg" id="logo" alt="Registration Background" class="registration-background-image"> -->
       
<div class="header">

            <img src="../img/logo-mark.svg" id="logo" alt="WanderVista Logo">
            <div class="header-text">
                <h1>Hotel Manager Registration Form</h1>
                <p>Join WanderVista and manage your hotel with ease.</p>
            </div>
        </div>

        <div class="topnav">
            <a href="HotelManagerRegistration.php" class="active">Hotel Manager</a>
        </div>

        <!-- novalidate turns off the browser's own checks, so our JavaScript does all the validation -->
        <form method="post" action="" onsubmit="return validateHotelManagerForm()" onreset="clearAllErrors()" novalidate>

            <fieldset>
                <legend>Personal Information</legend>

                <table>
                    <tr>
                        <td><label for="ManagerName">Full Name:</label></td>
                        <td>
                            <input type="text" id="ManagerName" name="ManagerName" placeholder="Enter full name" value="<?php echo htmlspecialchars($Name); ?>">
                            <p class="error" id="NameError"><?php echo $NameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="ManagerEmail">Email:</label></td>
                        <td>
                            <input type="email" id="ManagerEmail" oninput="checkEmail()" name="ManagerEmail" placeholder="Enter email" value="<?php echo htmlspecialchars($Email); ?>">
                            <p class="error" id="EmailError" aria-live="polite"><?php echo $EmailError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="ManagerPhone">Phone:</label></td>
                        <td>
                            <input type="tel" id="ManagerPhone" oninput="checkPhone()" name="ManagerPhone" placeholder="e.g. 01712345678" value="<?php echo htmlspecialchars($Phone); ?>">
                            <p class="error" id="PhoneError" aria-live="polite"><?php echo $PhoneError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label>Gender:</label></td>
                        <td>
                            <label class="choice">
                                <input type="radio" name="gender" value="Male" <?php if($Gender == "Male") echo "checked"; ?>> Male
                            </label>

                            <label class="choice">
                                <input type="radio" name="gender" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female
                            </label>

                            <label class="choice">
                                <input type="radio" name="gender" value="Other" <?php if($Gender == "Other") echo "checked"; ?>> Other
                            </label>

                            <p class="error" id="GenderError"><?php echo $GenderError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="ManagerDOB">Date of Birth:</label></td>
                        <td>
                            <input type="date" id="ManagerDOB" name="ManagerDOB" value="<?php echo htmlspecialchars($DOB); ?>">
                            <p class="error" id="DOBError"><?php echo $DOBError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>


            <fieldset>
                <legend>Hotel Information</legend>

                <table>
                    <tr>
                        <td><label for="HotelName">Hotel Name:</label></td>
                        <td>
                            <input type="text" id="HotelName" name="HotelName" placeholder="Enter hotel name" value="<?php echo htmlspecialchars($HotelName); ?>">
                            <p class="error" id="HotelNameError"><?php echo $HotelNameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="HotelType">Hotel Type:</label></td>
                        <td>
                            <select id="HotelType" name="HotelType">
                                <option value="" <?php if($HotelType == "") echo "selected"; ?>>-- Select Hotel Type --</option>
                                <option value="Hotel" <?php if($HotelType == "Hotel") echo "selected"; ?>>Hotel</option>
                                <option value="Resort" <?php if($HotelType == "Resort") echo "selected"; ?>>Resort</option>
                                <option value="Guest House" <?php if($HotelType == "Guest House") echo "selected"; ?>>Guest House</option>
                                <option value="Boutique Hotel" <?php if($HotelType == "Boutique Hotel") echo "selected"; ?>>Boutique Hotel</option>
                            </select>
                            <p class="error" id="HotelTypeError"><?php echo $HotelTypeError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="HotelAddress">Hotel Address:</label></td>
                        <td>
                            <textarea id="HotelAddress" name="HotelAddress" placeholder="Enter hotel address"><?php echo htmlspecialchars($Address); ?></textarea>
                            <p class="error" id="AddressError"><?php echo $AddressError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="HotelCity">City / District:</label></td>
                        <td>
                            <input type="text" id="HotelCity" name="HotelCity" placeholder="Enter city or district" value="<?php echo htmlspecialchars($City); ?>">
                            <p class="error" id="CityError"><?php echo $CityError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="RoomNumber">Number of Rooms:</label></td>
                        <td>
                            <input type="number" id="RoomNumber" name="RoomNumber" placeholder="Enter total rooms" value="<?php echo htmlspecialchars($Rooms); ?>">
                            <p class="error" id="RoomError"><?php echo $RoomError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="HotelWebsite">Hotel Website:</label></td>
                        <td>
                            <input type="url" id="HotelWebsite" name="HotelWebsite" placeholder="https://example.com" value="<?php echo htmlspecialchars($Website); ?>">
                            <p class="error" id="WebsiteError"><?php echo $WebsiteError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>


            <fieldset>
                <legend>Professional Information</legend>

                <table>
                    <tr>
                        <td><label for="Position">Position / Job Title:</label></td>
                        <td>
                            <select id="Position" name="Position">
                                <option value="" <?php if($Position == "") echo "selected"; ?>>-- Select Position --</option>
                                <option value="General Manager" <?php if($Position == "General Manager") echo "selected"; ?>>General Manager</option>
                                <option value="Assistant Manager" <?php if($Position == "Assistant Manager") echo "selected"; ?>>Assistant Manager</option>
                                <option value="Hotel Manager" <?php if($Position == "Hotel Manager") echo "selected"; ?>>Hotel Manager</option>
                                <option value="Operations Manager" <?php if($Position == "Operations Manager") echo "selected"; ?>>Operations Manager</option>
                            </select>
                            <p class="error" id="PositionError"><?php echo $PositionError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Experience">Experience (years):</label></td>
                        <td>
                            <input type="number" id="Experience" name="Experience" placeholder="0 - 40" value="<?php echo htmlspecialchars($Experience); ?>">
                            <p class="error" id="ExperienceError"><?php echo $ExperienceError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="LicenseNo">Hotel License No:</label></td>
                        <td>
                            <input type="text" id="LicenseNo" oninput="checkLicense()" name="LicenseNo" placeholder="Enter license number (e.g. HL123456)" value="<?php echo htmlspecialchars($License); ?>">
                            <p class="error" id="LicenseError" aria-live="polite"><?php echo $LicenseError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="BusinessRegNo">Business Registration No:</label></td>
                        <td>
                            <input type="text" id="BusinessRegNo" oninput="checkBusinessReg()" name="BusinessRegNo" placeholder="Enter registration number (e.g. BR123456)" value="<?php echo htmlspecialchars($BusinessReg); ?>">
                            <p class="error" id="BusinessRegError" aria-live="polite"><?php echo $BusinessRegError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>


            <fieldset>
                <legend>Account</legend>

                <table>
                    <tr>
                        <td><label for="UserName">Username:</label></td>
                        <td>
                            <input type="text" id="UserName" oninput="checkUser()" name="UserName" placeholder="4 - 15 characters" value="<?php echo htmlspecialchars($UserName); ?>">
                            <p class="error" id="UserNameError" aria-live="polite"><?php echo $UserNameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Password">Password:</label></td>
                        <td>
                            <input type="password" id="Password" name="Password" placeholder="Enter password">
                            <p class="hint">At least 8 characters with an uppercase letter, a lowercase letter and a number</p>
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


            <p id="ResultText"></p>

            <input type="submit" id="submit" value="Register">
            <input type="reset" id="reset" value="Reset">
    
         <p style="text-align: center; margin-top: 15px;color: #13005f; font-size: 20px;">
    Do you have an account?
    <a href="HotelManagerLogin.php"
       style="color: #0E7C86; text-decoration: none; font-weight: bold; font-size: 20px;">
        Login Here
    </a>
</p>
        </form>


    

        <div class="footer">
            <h5>WanderVista | Hotel Manager Registration</h5>
        </div>

    </body>
</html>
