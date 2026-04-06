<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "ABDev";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM jobs";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jobs Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">Latest Jobs</h2>

    <div class="row">

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <?php echo $row['job_title']; ?>
                    </h5>

                    <p class="card-text">
                        Company: <?php echo $row['company']; ?>
                    </p>

                    <h6 class="text-success">
                        Salary: <?php echo $row['salary']; ?>
                    </h6>
                </div>
            </div>
        </div>

        <?php
            }
        } else {
            echo "<p>No jobs found</p>";
        }
        ?>

    </div>
</div>

</body>
</html>