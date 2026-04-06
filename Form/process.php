<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $complaint = $_POST['complaint'];

    $data = [
        "name" => $name,
        "complaint" => $complaint,
        "date" => date("Y-m-d H:i:s")
    ];

    $jsonData = json_encode($data);

    $file = fopen("complaints.txt", "a");

    fwrite($file, $jsonData . PHP_EOL);

    fclose($file);

    echo "Complaint submitted successfully!";
}
?>