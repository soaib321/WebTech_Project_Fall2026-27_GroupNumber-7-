<?php
require_once __DIR__ . "/../../Controller/TourManagerRegistrationController.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Manager Registration</title>
    <link rel="stylesheet" href="../Design/TourRegistration.css">
</head>
<body>
<div class="top">
    <div class="brand">
        <img src="../img/Logo.svg" class="logo">
        <div>
            <h1>WanderVista</h1>
            <p>Tour Manager Portal</p>
        </div>
    </div>
</div>
<div class="navigation">
    <a href="TourManagerRegistration.php">Register</a>
    <a href="TourManagerLogin.php">Login</a>
    <a href="TourManagerDashboard.php">Dashboard</a>
    <a href="TourPlanning.php">Tour Planning</a>
</div>
<div class="container">
    <h2>Tour Manager Registration</h2>
    <p>Fill in the form to create your account.</p>
    <form method="post" action="" onsubmit="registerManager(); 
        if(document.getElementById('ResultText').classList.contains('validation-success')) { 
        let days = document.querySelectorAll('input[name=days]'); 
            for(let i = 0; i < days.length; i++) 
        { 
            days[i].name = 'days[]'; 
        } 
            return true; 
        } 
         return false;" onreset="clearMessages()" novalidate>
        <fieldset>
            <legend>Personal Information</legend>
            <table>
                <tr><td><label for="FullName">Full Name:</label></td>
                    <td><input type="text" id="FullName" name="FullName" placeholder="Enter Your Name" value="<?php echo htmlspecialchars($Name, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="NameError"><?php echo htmlspecialchars($NameError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
                <tr><td><label for="Email">Email:</label></td>
                    <td><input type="text" id="Email" name="Email" placeholder="Enter Your Email" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, 'UTF-8'); ?>" onblur="checkTourManagerEmail()" oninput="clearTourManagerCheck('email')">
                        <p class="error" id="EmailError"><?php echo htmlspecialchars($EmailError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
                <tr><td><label for="Phone">Phone:</label></td>
                    <td><input type="text" id="Phone" name="Phone" placeholder="Enter Your Phone Number" value="<?php echo htmlspecialchars($Phone, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="PhoneError"><?php echo htmlspecialchars($PhoneError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
                <tr><td><label for="Age">Age:</label></td>
                    <td><input type="number" id="Age" name="Age" placeholder="Enter Your Age" value="<?php echo htmlspecialchars($Age, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="AgeError"><?php echo htmlspecialchars($AgeError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
                <tr><td><label for="Gender">Gender:</label></td>
                <td>
                    <label><input type="radio" name="gender" value="Male" <?php if($Gender == "Male") { echo "checked"; } ?>> Male</label>
                    <label><input type="radio" name="gender" value="Female" <?php if($Gender == "Female") { echo "checked"; } ?>> Female</label>
                    <label><input type="radio" name="gender" value="Other" <?php if($Gender == "Other") { echo "checked"; } ?>> Other</label>
                    <p class="error" id="GenderError"><?php echo htmlspecialchars($GenderError, ENT_QUOTES, 'UTF-8'); ?></p>
                </td></tr>
            </table>
        </fieldset>
        <fieldset>
            <legend>Professional Information</legend>
            <table>
                <tr><td><label for="ManagerId">Manager ID:</label></td>
                    <td><input type="text" id="ManagerId" name="ManagerId" placeholder="Enter Your Manager ID" value="<?php echo htmlspecialchars($ManagerId, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="ManagerIdError"><?php echo htmlspecialchars($ManagerIdError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
                <tr><td><label for="Experience">Experience (Years):</label></td>
                    <td><input type="number" id="Experience" name="Experience" placeholder="Enter Your Experience" value="<?php echo htmlspecialchars($Experience, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="ExperienceError"><?php echo htmlspecialchars($ExperienceError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
                <tr><td><label for="Specialty">Tour Specialty:</label></td>
                <td>
                    <select id="Specialty" name="Specialty">
                        <option value="">Select</option>
                        <option <?php if($Specialty == "Adventure") { echo "selected"; } ?>>Adventure</option>
                        <option <?php if($Specialty == "Nature") { echo "selected"; } ?>>Nature</option>
                        <option <?php if($Specialty == "Cultural") { echo "selected"; } ?>>Cultural</option>
                        <option <?php if($Specialty == "City Tours") { echo "selected"; } ?>>City Tours</option>
                    </select>
                    <p class="error" id="SpecialtyError"><?php echo htmlspecialchars($SpecialtyError, ENT_QUOTES, 'UTF-8'); ?></p>
                </td></tr>
                <tr><td><label for="Location">Preferred Location:</label></td>
                    <td><input type="text" id="Location" name="Location" placeholder="Enter Your Preferred Location" value="<?php echo htmlspecialchars($Location, ENT_QUOTES, 'UTF-8'); ?>"><p class="error" id="LocationError"><?php echo htmlspecialchars($LocationError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>

                <tr><td><label for="Days">Available Days:</label></td>
                <td>
                    <label><input type="checkbox" name="days" value="Friday" <?php if(in_array("Friday", $Days)) { echo "checked"; } ?>> Friday</label>
                    <label><input type="checkbox" name="days" value="Saturday" <?php if(in_array("Saturday", $Days)) { echo "checked"; } ?>> Saturday</label>
                    <label><input type="checkbox" name="days" value="Sunday" <?php if(in_array("Sunday", $Days)) { echo "checked"; } ?>> Sunday</label>
                    <label><input type="checkbox" name="days" value="Monday" <?php if(in_array("Monday", $Days)) { echo "checked"; } ?>> Monday</label>
                    <label><input type="checkbox" name="days" value="Tuesday" <?php if(in_array("Tuesday", $Days)) { echo "checked"; } ?>> Tuesday</label>
                    <label><input type="checkbox" name="days" value="Wednesday" <?php if(in_array("Wednesday", $Days)) { echo "checked"; } ?>> Wednesday</label>
                    <label><input type="checkbox" name="days" value="Thursday" <?php if(in_array("Thursday", $Days)) { echo "checked"; } ?>> Thursday</label>
                    <p class="error" id="DaysError"><?php echo htmlspecialchars($DaysError, ENT_QUOTES, 'UTF-8'); ?></p>
                </td></tr>
            </table>
        </fieldset>
        <fieldset>
            <legend>Account Information</legend>
            <table>
                <tr><td><label for="Username">Username:</label></td>
                    <td><input type="text" id="Username" name="Username" placeholder="Enter Your Username" value="<?php echo htmlspecialchars($Username, ENT_QUOTES, 'UTF-8'); ?>" onblur="checkTourManagerUsername()" oninput="clearTourManagerCheck('username')"><p class="error" id="UsernameError"><?php echo htmlspecialchars($UsernameError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
                <tr><td><label for="Password">Password:</label></td>
                    <td><input type="password" id="Password" name="Password" placeholder="Enter Your Password"><p class="error" id="PasswordError"><?php echo htmlspecialchars($PasswordError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
                <tr><td><label for="ConfirmPassword">Confirm Password:</label></td>
                    <td><input type="password" id="ConfirmPassword" name="ConfirmPassword" placeholder="Confirm Your Password"><p class="error" id="ConfirmError"><?php echo htmlspecialchars($ConfirmError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
            </table>
        </fieldset>
        <p id="ResultText" <?php if($RegistrationSuccess) { 
            echo 'class="validation-success"'; } 
            ?>><?php echo htmlspecialchars($RegistrationMessage, ENT_QUOTES, 'UTF-8'); ?></p>
            
        <div class="buttons">
            <input type="submit" value="Register">
            <input type="reset" value="Clear">
        </div>
    </form>
    <p class="center">Already registered? <a href="TourManagerLogin.php">Login here</a></p>
</div>
<div class="footer">WanderVista | Tour Manager | Created by Swachchho</div>
<script src="../JS/TourRegistration.js"></script>
<script src="../JS/checkTourManager.js"></script>
</body>
</html>
