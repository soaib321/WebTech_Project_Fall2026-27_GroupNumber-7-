<?php
require_once __DIR__ . "/../../Controller/TouristDashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../Design/TouristDashboard.css">
    <script src="../JS/TouristDashboard.js" defer></script>

    <title>Tourist Dashboard | WanderVista</title>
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
                <a href="TouristDashboard.php" class="active">Dashboard</a>
            </nav>

        </header>

        <div class="header">
            <h1>Tourist Dashboard</h1>
            <p>Welcome to your personal travel dashboard.</p>
        </div>

        <!-- Welcome Section -->
        <section class="welcome-section">

            <h2>Welcome, <span id="WelcomeName"><?php echo htmlspecialchars($Name); ?></span>!</h2>

            <p>
                Explore Bangladesh and manage your tourist profile
                from one place.
            </p>

        </section>

        <main class="dashboard-content">

            <section class="dashboard-card">

                <h2>My Profile</h2>

                <table>

                    <tr>
                        <td><strong>Name</strong></td>
                        <td id="DashboardName"><?php echo htmlspecialchars($Name); ?></td>
                    </tr>

                    <tr>
                        <td><strong>Username</strong></td>
                        <td id="DashboardUsername"><?php echo htmlspecialchars($UserName); ?></td>
                    </tr>

                    <tr>
                        <td><strong>Email</strong></td>
                        <td id="DashboardEmail"><?php echo htmlspecialchars($Email); ?></td>
                    </tr>

                    <tr>
                        <td><strong>Phone</strong></td>
                        <td id="DashboardPhone"><?php echo htmlspecialchars($Phone); ?></td>
                    </tr>

                    <tr>
                        <td><strong>Age</strong></td>
                        <td id="DashboardAge"><?php echo htmlspecialchars($Age); ?></td>
                    </tr>

                    <tr>
                        <td><strong>Gender</strong></td>
                        <td id="DashboardGender"><?php echo htmlspecialchars($Gender); ?></td>
                    </tr>

                    <tr>
                        <td><strong>Nationality</strong></td>
                        <td id="DashboardNationality"><?php echo htmlspecialchars($Nationality); ?></td>
                    </tr>

                    <tr>
                        <td><strong>Favourite Destination</strong></td>
                        <td id="DashboardDestination"><?php echo htmlspecialchars($Destination); ?></td>
                    </tr>

                </table>

            </section>

            <section class="dashboard-card">

                <h2>Explore Bangladesh</h2>

                <p>
                    Discover beautiful places, natural attractions
                    and cultural destinations across Bangladesh.
                </p>

            </section>

        </main>

        <div class="logout-section">

            <button type="button" class="primary-button"
                onclick="logoutTourist()">
                Logout
            </button>

        </div>

        <footer class="footer">
            WanderVista | Offline educational project | HTML, CSS and JavaScript
        </footer>

    </div>

</body>
</html>