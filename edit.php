<?php
require 'db.php';
$id = $_GET['id'];

// Fetch current data
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    die("Student not found.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?";
    $pdo->prepare($sql)->execute([$_POST['name'], $_POST['email'], $_POST['course'], $id]);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student | Management System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f4f7f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .update-card {
            border: none;
            border-top: 5px solid #ffc107; /* Warning yellow accent */
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .btn-update {
            background-color: #ffc107;
            border: none;
            color: #000;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-update:hover {
            background-color: #e0a800;
            transform: scale(1.02);
        }
        .breadcrumb-item a {
            text-decoration: none;
            color: #6c757d;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8">
            
            <!-- Breadcrumb Navigation -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Student</li>
                </ol>
            </nav>

            <div class="card update-card p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-warning-subtle p-3 rounded-circle me-3">
                        <i class="fa-solid fa-user-pen text-warning fs-4"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">Edit Profile</h4>
                        <small class="text-muted">Updating record for ID: #<?= htmlspecialchars($id) ?></small>
                    </div>
                </div>

                <form method="POST">
                    <!-- Name Field -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-regular fa-user text-muted"></i></span>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($student['name']) ?>" required>
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-regular fa-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($student['email']) ?>" required>
                        </div>
                    </div>

                    <!-- Course Field -->
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase">Enrolled Course</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-graduation-cap text-muted"></i></span>
                            <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($student['course']) ?>" required>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-update py-2">
                            Save Changes
                        </button>
                        <a href="index.php" class="btn btn-light py-2 border">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>