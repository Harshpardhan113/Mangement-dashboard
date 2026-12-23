<?php
include 'db.php';

$id = intval($_GET['id']);

$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Student not found!");
}

if(isset($_POST['update'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $stmt = mysqli_prepare($conn,
        "UPDATE students SET name=?, email=?, phone=?, course=? WHERE id=?");

    mysqli_stmt_bind_param($stmt, "ssssi",
        $name, $email, $phone, $course, $id);

    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4">

<h2>Edit Student</h2>

<form method="POST">

<input name="name" class="form-control mb-3"
value="<?php echo htmlspecialchars($row['name']); ?>" required>

<input name="email" type="email" class="form-control mb-3"
value="<?php echo htmlspecialchars($row['email']); ?>" required>

<input name="phone" class="form-control mb-3"
value="<?php echo htmlspecialchars($row['phone']); ?>" required>

<input name="course" class="form-control mb-3"
value="<?php echo htmlspecialchars($row['course']); ?>" required>

<button name="update" class="btn btn-success">Update Student</button>

</form>

</div>
</div>

</body>
</html>