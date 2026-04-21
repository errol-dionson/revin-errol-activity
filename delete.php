<?php
require 'db.php';

$message = "";

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    $sql = "DELETE FROM students WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute(['id' => $id])) {
        $message = "Student deleted successfully!";
    } else {
        $message = "Failed to delete student.";
    }
}
?>

<?php if (!empty($message)) echo $message; ?>

<form method="POST">
    <input type="number" name="id" placeholder="Enter Student ID to delete" required>
    <button type="submit">Delete Student</button>
</form>