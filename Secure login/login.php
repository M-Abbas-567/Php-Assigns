<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "1234") {
        $_SESSION['user'] = $username; 
        
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded shadow-md w-80">
    <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>

    <?php if (isset($error)) { ?>
        <p class="text-red-500 text-sm mb-3"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username"
            class="w-full p-2 mb-3 border rounded" required>

        <input type="password" name="password" placeholder="Password"
            class="w-full p-2 mb-3 border rounded" required>

        <button class="w-full bg-blue-500 text-white p-2 rounded">
            Login
        </button>
    </form>
</div>

</body>
</html>