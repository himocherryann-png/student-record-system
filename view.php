<?php
session_start();
include 'config.php';

// Auth check
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Get ID from URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        echo "Student not found.";
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand">Student Details</span>
            <a href="index.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-info text-white text-center">
                        <h4 class="mb-0">Student Profile</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">Student ID:</th>
                                <td><?= $student['id']; ?></td>
                            </tr>
                            <tr>
                                <th>Full Name:</th>
                                <td><?= $student['name']; ?></td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td><?= $student['email']; ?></td>
                            </tr>
                            <tr>
                                <th>Course:</th>
                                <td><span class="badge bg-primary"><?= $student['course']; ?></span></td>
                            </tr>
                        </table>
                    </div>
                    <div class="card-footer text-center">
                        <a href="edit.php?id=<?= $student['id']; ?>" class="btn btn-warning">Edit Details</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>