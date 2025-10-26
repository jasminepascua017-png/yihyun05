<?php
require 'config.php';

$result = $conn->query("
  SELECT reports.report_text, reports.report_date, users.username 
  FROM reports 
  JOIN users ON reports.user_id = users.id 
  ORDER BY reports.id DESC
");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
