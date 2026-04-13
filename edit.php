<?php
include 'config.php';

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['course'], $id]);
    header("Location: index.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-5">
        <div class="container">
            <span class="navbar-brand">School Dashboard > Edit Student</span>
            <a href="index.php" class="btn btn-outline-light btn-sm">Back to List</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-warning text-dark fw-bold">
                        Update Student Information
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Course</label>
                                <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($data['course']) ?>" required>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" name="update" class="btn btn-warning fw-bold">Update Record</button>
                                <a href="index.php" class="btn btn-light border">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
                <p class="text-center text-muted mt-3 small">Editing ID: #<?= $id ?></p>
            </div>
        </div>
    </div>

</body>
</html>