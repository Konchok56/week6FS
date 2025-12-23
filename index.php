<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>STUDENTS</h1>

<a href="add.php" class="add-btn">Add Student</a>

<?php
include 'db.php';
$sql = "SELECT * FROM students";
$stmt = $conn->query($sql);
?>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['course'] ?></td>
    <td class="action">
        <a href="edit.php?id=<?= $row['id'] ?>">EDIT</a>
        <a href="delete.php?id=<?= $row['id'] ?>">DELETE</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
