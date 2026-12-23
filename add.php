<?php
include 'db.php';

if(isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO students (name,email,phone,course) VALUES (?,?,?,?)");

    mysqli_stmt_bind_param($stmt, "ssss",
        $name, $email, $phone, $course);

    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">

<h2>Add New Student</h2>

<form method="POST">

<input type="text" name="name" class="form-control mb-3" placeholder="Student Name" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>

<input type="text" name="phone" class="form-control mb-3" placeholder="Phone Number" required>

<select name="course" class="form-control mb-3" required>
    <option value="">Select Course</option>
    <option>Web Development</option>
    <option>PHP Development</option>
    <option>Python</option>
    <option>Graphic Designing</option>
</select>

<button name="submit" class="btn btn-primary">Save Student</button>

<a href="index.php" class="btn btn-secondary">Back</a>

</form>

</div>
</div>

</body>
</html>