<?php
require 'db.php';

$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students (name, email, course) VALUES (:name, :email, :course)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute(['name' => $name, 'email' => $email, 'course' => $course])) {
        $message = "Student enrolled successfully!";
        $status = "success";
    } else {
        $message = "Something went wrong. Please try again.";
        $status = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Enrollment | Advanced UI</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        .btn-primary {
            background: #764ba2;
            border: none;
            padding: 12px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #5a3682;
            transform: translateY(-2px);
        }
        .form-floating > label {
            color: #6c757d;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <!-- Status Message -->
            <?php if ($message): ?>
                <div class="alert alert-<?= $status ?> alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card p-4">
                <div class="text-center mb-4">
                    <div class="icon-box mb-2">
                        <i class="fa-solid fa-user-graduate fa-3x text-primary" style="color: #764ba2 !important;"></i>
                    </div>
                    <h3 class="fw-bold">Student Portal</h3>
                    <p class="text-muted">Fill in the details to register a new student</p>
                </div>

                <form method="POST" action="">
                    <!-- Name Input -->
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control" id="floatingName" placeholder="John Doe" required>
                        <label for="floatingName"><i class="fa-regular fa-user me-2"></i>Full Name</label>
                    </div>

                    <!-- Email Input -->
                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="name@example.com" required>
                        <label for="floatingEmail"><i class="fa-regular fa-envelope me-2"></i>Email Address</label>
                    </div>

                    <!-- Course Input -->
                    <div class="form-floating mb-4">
                        <input type="text" name="course" class="form-control" id="floatingCourse" placeholder="Computer Science" required>
                        <label for="floatingCourse"><i class="fa-solid fa-book-open me-2"></i>Course Name</label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">
                        <i class="fa-solid fa-plus-circle me-2"></i>Add Student
                    </button>
                </form>
            </div>
            
            <p class="text-center mt-4 text-white-50 small">© 2024 Student Management System</p>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>