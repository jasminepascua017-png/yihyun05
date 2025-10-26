<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo "not_logged_in";
    exit;
}

$user_id = $_SESSION['user_id'];
$report = trim($_POST['report']);

if ($report == "") {
    echo "empty";
    exit;
}

$stmt = $conn->prepare("INSERT INTO reports (user_id, report_text, report_date) VALUES (?, ?, NOW())");
$stmt->bind_param("is", $user_id, $report);
$stmt->execute();
$stmt->close();

echo "success";
?>
