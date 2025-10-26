<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $report = trim($_POST['report'] ?? '');

    if ($report === "") {
        echo "empty";
        exit;
    }

    $user_id = $_SESSION['user_id'] ?? 0;
    
    $stmt = $conn->prepare("INSERT INTO reports (user_id, report_text) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $report);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "db_error";
    }

    $stmt->close();
    $conn->close();
}
?>
