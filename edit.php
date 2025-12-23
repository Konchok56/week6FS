<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1 class="edit-title">EDIT STUDENT</h1>

<form method="POST">
    <label>Name</label>
    <input type="text" name="name" value="<?= $student['name'] ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= $student['email'] ?>" required>

    <label>Course</label>
    <input type="text" name="course" value="<?= $student['course'] ?>" required>

    <button type="submit" name="update">Update Student</button>
</form>

</body>
</html>
