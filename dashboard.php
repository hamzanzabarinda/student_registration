<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require 'config.php';

// Get counts
$studentCount = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$userCount = $pdo->query("SELECT COUNT(*) FROM L4_SODB")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
            <nav class="dashboard-nav">
                <a href="dashboard.php" class="active">Dashboard</a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="add_user.php">Add New User</a>
                <?php endif; ?>
                <a href="register_student.php">Register New Student</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>
        <main>
            <div class="stats">
                <div class="card">
                    <h3>Total Students</h3>
                    <p class="stat-number"><?= $studentCount ?></p>
                </div>
                <div class="card">
                    <h3>System Users</h3>
                    <p class="stat-number"><?= $userCount ?></p>
                </div>
            </div>
            <section class="recent">
                <h2>Recently Registered Students</h2>
                <?php
                $recent = $pdo->query("SELECT full_name, course, registered_at FROM students ORDER BY registered_at DESC LIMIT 5");
                if ($recent->rowCount() > 0) {
                    echo "<ul>";
                    while ($row = $recent->fetch()) {
                        echo "<li>{$row['full_name']} - {$row['course']} ({$row['registered_at']})</li>";
                    }
                    echo "</ul>";
                } else {
                    echo "<p>No students registered yet.</p>";
                }
                ?>
            </section>
        </main>
    </div>
</body>
</html>