<?php
session_start();
if(empty($_SESSION["hotelManagerLoggedIn"]))
{
    header("Location: HotelManagerLogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en-US">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Account Settings | WanderVista</title>

        <link rel="stylesheet" href="../Design/hotelManager.css">
        <link rel="stylesheet" href="../Design/accountSettings.css">

        <script src="../JS/main.js"></script>
        <script src="../JS/validation1.js"></script>
        <script src="../JS/hotelManager.js"></script>

    </head>

    <body class="hotelManager">


        <div class="header">

            <img src="../img/logo-mark.svg" id="logo" alt="WanderVista Logo">

            <div class="header-text">
                <h1>Hotel Manager Account Settings</h1>
                <p>Manage your account security.</p>
            </div>

        </div>



        <div class="topnav">

            <a href="HotelManagerDashboard.php">Dashboard</a>
            <a href="HotelManagerAccountSettings.php" class="active">Account Settings</a>
            <a href="HotelFacilitiesPolicies.php">Facilities & Policies</a>
            <a href="HotelRoomManagement.php">Room Management</a>
            <a href="HotelBookingManagement.php">Booking Management</a>
            <a href="HotelManagerLogin.php" onclick="document.getElementById('logoutForm').submit(); return false;">Logout</a>

        </div>



        <form onsubmit="return validateHotelManagerAccountSettings()"
              onreset="clearAllErrors()"
              novalidate>

            <fieldset>

                <legend>Account Information</legend>

                <table>

                    <tr>
                        <td>
                            <label for="CurrentPassword">Current Password:</label>
                        </td>

                        <td>
                            <input type="password" id="CurrentPassword"
                                   placeholder="Enter current password">

                            <p class="error" id="CurrentPasswordError"></p>
                        </td>
                    </tr>


                    <tr>
                        <td>
                            <label for="NewPassword">New Password:</label>
                        </td>

                        <td>
                            <input type="password" id="NewPassword"
                                   placeholder="Enter new password">

                            <p class="hint">
                                At least 8 characters with an uppercase letter,
                                a lowercase letter and a number.
                            </p>

                            <p class="error" id="NewPasswordError"></p>
                        </td>
                    </tr>


                    <tr>
                        <td>
                            <label for="ConfirmNewPassword">Confirm New Password:</label>
                        </td>

                        <td>
                            <input type="password" id="ConfirmNewPassword"
                                   placeholder="Re-enter new password">

                            <p class="error" id="ConfirmNewPasswordError"></p>
                        </td>
                    </tr>

                </table>

            </fieldset>


            <p id="ResultText"></p>


            <input type="submit" id="submit" value="Update Password">

            <input type="reset" id="reset" value="Reset">


            <p style="text-align: center; margin-top: 15px;">
                <a href="HotelManagerDashboard.php"
                   style="color: #0E7C86; text-decoration: none; font-weight: bold;">
                    Back to Dashboard
                </a>
            </p>

        </form>



        <div class="footer">

            <h5>WanderVista | Hotel Manager Account Settings</h5>

        </div>


        <script>
            
        </script>

    <form id="logoutForm" method="post" action="HotelManagerLogin.php" style="display:none"><input type="hidden" name="logout" value="1"></form>
    </body>

</html>
