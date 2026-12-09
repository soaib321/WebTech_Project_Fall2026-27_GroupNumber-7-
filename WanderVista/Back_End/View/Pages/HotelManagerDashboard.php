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

        <title>Hotel Manager Dashboard | WanderVista</title>

        <link rel="stylesheet" href="../Design/hotelManager.css">
        <link rel="stylesheet" href="../Design/Dashboard.css">

        <script src="../JS/main.js"></script>
        <script src="../JS/hotelManager.js"></script>

    </head>

    <body class="hotelManager">

        <div class="header">

            <img src="../img/logo-mark.svg" id="logo" alt="WanderVista Logo">

            <div class="header-text">
                <h1>Hotel Manager Dashboard</h1>
            </div>

        </div>


        <div class="topnav">

            <a href="HotelManagerDashboard.php" class="active">Dashboard</a>
            <a href="HotelManagerLogin.php" onclick="document.getElementById('logoutForm').submit(); return false;">Logout</a>

        </div>


        <div class="welcome">

            <h2>Welcome, <span id="dashboardUserName"><?php echo htmlspecialchars($_SESSION["hotelManagerName"]); ?></span>!</h2>

            <p>Welcome to your WanderVista dashboard.</p>
            <p>Manage your hotel activities from here.</p>

        </div>


        <div class="dashboard">

            <h2>Dashboard Menu</h2>

            <table>

                <tr>

                    <td>
                        <h3>Account Settings</h3>
                        <p>Manage your account and password settings.</p>
                        <a href="HotelManagerAccountSettings.php">Manage Account</a>
                    </td>

                    <td>
                        <h3>Hotel Facilities & Policies</h3>
                        <p>Manage hotel facilities, services and policies.</p>
                        <a href="HotelFacilitiesPolicies.php">Manage Facilities</a>
                    </td>

                </tr>


                <tr>

                    <td>
                        <h3>Room Management</h3>
                        <p>Add and manage individual hotel rooms.</p>
                        <a href="HotelRoomManagement.php">Manage Rooms</a>
                    </td>

                    <td>
                        <h3>Booking Management</h3>
                        <p>Manage guest reservations and booking details.</p>
                        <a href="HotelBookingManagement.php">Manage Bookings</a>
                    </td>

                </tr>

            </table>

        </div>


        <div class="footer">

            <h5>WanderVista | Hotel Manager Dashboard</h5>

        </div>


        <script>
            
        </script>

    <form id="logoutForm" method="post" action="HotelManagerLogin.php" style="display:none"><input type="hidden" name="logout" value="1"></form>
    </body>

</html>
