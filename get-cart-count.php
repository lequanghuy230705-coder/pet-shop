<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['total_count' => 0]);
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$result = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
$row = $result->fetch_assoc();
$total_count = $row['total'] ?? 0;

echo json_encode(['total_count' => intval($total_count)]);
?>