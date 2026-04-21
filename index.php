<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Student Management</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .main-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            background: #fff;
        }
        .table thead th {
            background-color: #fcfcfc;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            color: #6c757d;
            border-bottom: 2px solid #f1f1f1;
        }
        .student-avatar {
            width: 35px;
            height: 35px;
            background: #e9ecef;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 10px;
            color: #764ba2;
        }
        .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
        }
        
        /* Footer Styling */
        footer {
            margin-top: auto;
            padding: 20px 0;
            background: #fff;
            border-top: 1px solid #eee;
        }
        .credits {
            font-size: 0.9rem;
            color: #6c757d;
        }
        .credits b {
            color: #764ba2;
            transition: color 0.3s ease;
        }
        .credits b:hover {
            color: #5a3682;
        }
    </style>
</head>
<body>

<!-- Modern Navigation -->
<nav class="navbar navbar-expand-lg navbar-light mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">
            <i class="fa-solid fa-graduation-cap me-2"></i>Student Management System
        </a>
        <div class="ms-auto">
            <a href="create.php" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="fa-solid fa-plus me-1"></i> New Student
            </a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold m-0">Student Directory</h3>
                <span class="badge bg-soft-primary text-primary border border-primary-subtle px-3 py-2">
                    Total Students: <?= count($students) ?>
                </span>
            </div>

            <div class="card main-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Student Detail</th>
                                <th>Course</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $s): ?>
                            <tr>
                                <td class="ps-4 text-muted">#<?= $s['id'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="student-avatar">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= htmlspecialchars($s['name']) ?></div>
                                            <div class="small text-muted"><?= htmlspecialchars($s['email']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-normal">
                                        <?= htmlspecialchars($s['course']) ?>
                                    </span>
                                </td>
                                <td>
                                    <!-- Edit Button -->
                                    <a href="edit.php?id=<?= $s['id'] ?>" 
                                       class="btn btn-action btn-outline-warning me-1" 
                                       title="Edit Student">
                                         <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <!-- Delete Button -->
                                    <a href="delete.php?id=<?= $s['id'] ?>" 
                                       class="btn btn-action btn-outline-danger" 
                                       title="Delete Student"
                                       onclick="return confirm('Permanently remove this student?')">
                                         <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if (empty($students)): ?>
                    <div class="text-center py-5">
                        <i class="fa-solid fa-folder-open fa-3x text-light mb-3"></i>
                        <p class="text-muted">No student records found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Footer with Credits -->
<footer class="text-center">
    <div class="container">
        <p class="credits mb-0">
            <i class="fa-solid fa-bolt-lightning me-1"></i> 
            Powered by <b>Revin & Errol</b> &copy; <?= date('Y') ?>
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>