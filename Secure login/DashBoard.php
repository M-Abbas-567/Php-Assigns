<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-100 flex items-center justify-center h-screen">

<div class="bg-white p-10 rounded shadow-lg text-center">
    <h1 class="text-3xl font-bold text-green-600">
        Welcome back, Admin!
    </h1>
</div>

</body>
</html>