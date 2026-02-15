<?php
session_start();
// Uncomment next line to require login:
// if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require 'config.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $course = $_POST['course'] ?? '';

    if ($full_name && $email && $course) {
        // Check if email already exists
        $check = $pdo->prepare('SELECT student_id FROM students WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $message = "<p class='error'>A student with this email already exists.</p>";
        } else {
            $stmt = $pdo->prepare('INSERT INTO students (full_name, email, course, registered_by) VALUES (?, ?, ?, ?)');
            $registered_by = $_SESSION['user_id'] ?? null; // null if public registration
            $stmt->execute([$full_name, $email, $course, $registered_by]);
            $message = "<p class='success'>Student registered successfully!</p>";
        }
    } else {
        $message = "<p class='error'>All fields are required.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Register New Student</h2>
        <?= $message ?>
        <form method="post" id="registerStudentForm">
            <div class="form-group">
                <label for="full_name">Full Name:</label>
                <input type="text" name="full_name" id="full_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label for="course">Course:</label>
                <input type="text" name="course" id="course" required>
            </div>
            <button type="submit" class="btn btn-primary">Register</button>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            <?php else: ?>
                <a href="index.html" class="btn btn-secondary">Home</a>
            <?php endif; ?>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>