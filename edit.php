<?php
require 'db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['course'], $id]);
    header("Location: index.php");
    exit;
}
?>

<form method="post">
    Name: <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required><br>
    Course: <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required><br>
    <button type="submit">Update Student</button>
</form>