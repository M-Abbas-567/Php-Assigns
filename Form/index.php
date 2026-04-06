<!DOCTYPE html>
<html>
<head>
    <title>Citizen Complaint Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded shadow-md w-96">
    <h2 class="text-2xl font-bold mb-4 text-center">Submit Complaint</h2>

    <form action="process.php" method="POST">
        <input type="text" name="name" placeholder="Citizen Name"
            class="w-full p-2 mb-3 border rounded" required>

        <textarea name="complaint" placeholder="Complaint Details"
            class="w-full p-2 mb-3 border rounded" required></textarea>

        <button class="w-full bg-green-500 text-white p-2 rounded">
            Submit
        </button>
    </form>
</div>

</body>
</html>