<?php
require_once __DIR__ . "/../../Controller/TourPlanningController.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Planning</title>
    <link rel="stylesheet" href="../Design/TourPlanning.css">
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
    <h2>Plan a Tour</h2>
    <p>Fill in the form to plan a new tour.</p>

    <form method="post" action="" onsubmit="planTour(); return document.getElementById('ResultText').classList.contains('validation-success');" onreset="clearMessages()" novalidate>
        <fieldset>
            <legend>Tour Information</legend>
            <table>
                <tr><td><label for="TourName">Tour Name:</label></td>
                    <td><input type="text" id="TourName" name="TourName" placeholder="Enter Tour Name" value="<?php echo htmlspecialchars($TourName, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="TourNameError"><?php echo htmlspecialchars($TourNameError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>

                <tr><td><label for="Destination">Destination:</label></td>
                    <td><input type="text" id="Destination" name="Destination" placeholder="Enter Destination" value="<?php echo htmlspecialchars($Destination, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="DestinationError"><?php echo htmlspecialchars($DestinationError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>

                <tr><td><label for="TourDate">Tour Date:</label></td>
                    <td><input type="date" id="TourDate" name="TourDate" value="<?php echo htmlspecialchars($TourDate, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="TourDateError"><?php echo htmlspecialchars($TourDateError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>

                <tr><td><label for="Tourists">Number of Tourists:</label></td>
                    <td><input type="number" id="Tourists" name="Tourists" placeholder="Enter Number of Tourists" value="<?php echo htmlspecialchars($Tourists, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="TouristsError"><?php echo htmlspecialchars($TouristsError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>

                <tr><td><label for="Budget">Budget (BDT):</label></td>
                    <td><input type="number" id="Budget" name="Budget" placeholder="Enter Budget" value="<?php echo htmlspecialchars($Budget, ENT_QUOTES, 'UTF-8'); ?>">
                        <p class="error" id="BudgetError"><?php echo htmlspecialchars($BudgetError, ENT_QUOTES, 'UTF-8'); ?></p></td></tr>
            </table>
        </fieldset>

        <p id="ResultText" <?php if($TourSuccess) { 
            echo 'class="validation-success"'; } 
            ?>><?php echo htmlspecialchars($TourMessage, ENT_QUOTES, 'UTF-8'); ?></p>

        <div class="buttons">
            <input type="submit" value="Submit">
            <input type="reset" value="Clear">
        </div>
    </form>

    <p class="center"><a href="TourManagerDashboard.php">Back to Dashboard</a></p>
</div>
<div class="footer">WanderVista | Tour Manager | Created by Swachchho</div>
<script src="../JS/TourPlanning.js"></script>
</body>
</html>
