<?php
require 'db.php';

$message = "";
$student = null;

// 1. Fetch student details if ID is provided via GET (from the index link)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $student = $stmt->fetch();

    if (!$student) {
        $message = "Student not found.";
    }
}

// 2. Handle the actual deletion via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM students WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute(['id' => $id])) {
        // Redirect back to index with a success flag
        header("Location: index.php?msg=deleted");
        exit;
    } else {
        $message = "Error: Could not delete the record.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student | Student Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar { background: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .main-card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); background: #fff; }
        .student-avatar { width: 60px; height: 60px; background: #fff5f5; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; color: #dc3545; font-size: 1.5rem; margin-bottom: 15px; border: 1px solid #feb2b2; }
        footer { margin-top: auto; padding: 20px 0; background: #fff; border-top: 1px solid #eee; }
        .credits { font-size: 0.9rem; color: #6c757d; }
        .credits b { color: #764ba2; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">
            <i class="fa-solid fa-graduation-cap me-2"></i>Student Management System
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card main-card p-4">
                <div class="text-center">
                    <div class="student-avatar">
                        <i class="fa-solid fa-user-xmark"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Confirm Deletion</h3>
                    <p class="text-muted">Are you sure you want to permanently delete this student record? This action cannot be undone.</p>
                </div>

                <hr class="my-4" style="opacity: 0.1;">

                <?php if ($student): ?>
                    <div class="bg-light p-3 rounded-3 mb-4 border">
                        <div class="d-flex align-items-center">
                            <div class="ms-2">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($student['name']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($student['email']) ?></div>
                                <div class="badge bg-white text-dark border mt-2 fw-normal"><?= htmlspecialchars($student['course']) ?></div>
                            </div>
                        </div>
                    </div>

                    <form method="POST" class="d-flex gap-2">
                        <input type="hidden" name="id" value="<?= $student['id'] ?>">
                        <a href="index.php" class="btn btn-light w-100 rounded-pill fw-semibold">Cancel</a>
                        <button type="submit" name="confirm_delete" class="btn btn-danger w-100 rounded-pill fw-semibold">
                            Confirm Delete
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning text-center">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        <?= $message ?: "No student selected for deletion." ?>
                    </div>
                    <a href="index.php" class="btn btn-primary w-100 rounded-pill">Back to Dashboard</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<footer class="text-center">
    <div class="container">
        <p class="credits mb-0">
            <i class="fa-solid fa-bolt-lightning me-1"></i> 
            Powered by <b>Revin & Errol</b> &copy; <?= date('Y') ?>
        </p>
    </div>
</footer>

</body>
</html>