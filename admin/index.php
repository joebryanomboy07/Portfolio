
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

function getTotal($conn, $table) {
    $allowed = ['skills', 'projects', 'messages'];

    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    $result = $conn->query("SELECT COUNT(*) AS total FROM $table");

    return $result->fetch_assoc()['total'];
}

$skillsTotal = getTotal($conn, 'skills');
$projectsTotal = getTotal($conn, 'projects');
$messagesTotal = getTotal($conn, 'messages');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">

    <aside class="admin-sidebar">

        <h2>JB<span>.</span></h2>

        <p>PORTFOLIO ADMIN</p>

        <a href="index.php" class="active">Dashboard</a>
        <a href="about.php">Manage About</a>
        <a href="projects.php">Manage Projects</a>
        <a href="contact.php">Messages</a>

        <a href="logout.php" class="logout-link">Logout</a>

    </aside>

    <main class="admin-main">

        <header class="admin-header">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome to your portfolio management system.</p>
            </div>

            <div class="admin-user">
                Admin: <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
            </div>
        </header>

        <section class="dashboard-welcome">

            <h2>Hello, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>

            <p>
                Manage your personal information, programming skills,
                projects, and visitor messages here.
            </p>

        </section>

        <section class="dashboard-cards">

            <div class="dashboard-card">
                <h3>Total Skills</h3>
                <h1><?php echo $skillsTotal; ?></h1>
                <a href="about.php">Manage Skills →</a>
            </div>

            <div class="dashboard-card">
                <h3>Total Projects</h3>
                <h1><?php echo $projectsTotal; ?></h1>
                <a href="projects.php">Manage Projects →</a>
            </div>

            <div class="dashboard-card">
                <h3>Total Messages</h3>
                <h1><?php echo $messagesTotal; ?></h1>
                <a href="contact.php">View Messages →</a>
            </div>

        </section>

        <section class="dashboard-info">

            <h2>Portfolio Management</h2>

            <p>
                Keep your portfolio updated by managing your personal
                information, skills, and latest projects.
            </p>

            <a href="../index.php" target="_blank" class="btn-primary">
                View My Website
            </a>

        </section>

    </main>

</div>

</body>
</html>

<?php $conn->close(); ?>
