<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "pu_admissions";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $marks = $_POST['marks'];

    $stmt = $conn->prepare("INSERT INTO students (name, matric_marks) VALUES (?, ?)");

    $stmt->bind_param("si", $name, $marks);

    if ($stmt->execute()) {
        $success = "Admission Record Saved";
    } else {
        $success = "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PU Admissions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow">

        <h2 class="mb-4">Punjab University Admission Form</h2>

        <?php if ($success != "") { ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Student Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Matric Marks</label>
                <input type="number" name="marks" class="form-control" required>
            </div>

            <button class="btn btn-primary">Submit</button>
        </form>

    </div>
</div>

</body>
</html>