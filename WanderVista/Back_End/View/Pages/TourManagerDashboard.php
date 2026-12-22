<?php
session_start();

if(!isset($_SESSION["wandervista_tour_manager"]["id"]) ||
   ($_SESSION["wandervista_tour_manager"]["role"] ?? "") != "tour_manager")
{
    header("Location: TourManagerLogin.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Manager Dashboard</title>
    <link rel="stylesheet" href="../Design/TourDashboard.css">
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
<div class="container dashboard">
    <h2>Manager Dashboard</h2>
    <fieldset>
        <legend>My Dashboard</legend>

        <h3 id="WelcomeText">Welcome, Tour Manager!</h3>
        <p>Welcome to your Tour Manager dashboard.</p>

        <h3>Manager Information</h3>
        <table class="manager-table">
            <tr>
                <td>Manager Role</td>
                <td>Tour Manager</td>
            </tr>
            <tr>
                <td>Work</td>
                <td>Tour Planning and Management</td>
            </tr>
            <tr>
                <td>Account Status</td>
                <td>Active</td>
            </tr>
        </table>

        <h3>My Responsibilities</h3>
        <ul>
            <li>Plan and organize tours</li>
            <li>Manage travel schedules</li>
            <li>Help tourists with travel information</li>
            <li>Provide a good travel experience</li>
        </ul>

        <p><a href="TourPlanning.php">Plan a Tour</a></p>

        <form method="post" action="../../Controller/TourManagerLoginController.php">
            <button type="submit" name="logout" value="1">Logout</button>
        </form>

    </fieldset>
</div>
<div class="footer">WanderVista | Tour Manager | Created by Swachchho</div>
<script src="../JS/TourDashboard.js"></script>
</body>
</html>
