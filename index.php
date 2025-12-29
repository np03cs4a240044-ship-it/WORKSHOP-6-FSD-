<?php
// connect to database
$pdo = new PDO("mysql:host=localhost;dbname=school_db", "root", "");

// get all students
$students = $pdo->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Database</title>
    <style>
        body { font-family: Arial; }
        h1 { color: darkred; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; }
        th { background: lightgray; }
        a { color: blue; }
    </style>
</head>
<body>
    <h1>Welcome to Student Database!!!</h1>

    <a href="create.php">Add Student</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($students as $row): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['course']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                    <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>