<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Vui lòng đăng nhập để thêm vào giỏ hàng!']);
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $item_id = $data['id'];
    $item_name = $data['name'];
    $price = $data['price'];
    $quantity = isset($data['quantity']) ? intval($data['quantity']) : 1;

    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND item_id = ?");
    $stmt->bind_param("is", $user_id, $item_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $update = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND item_id = ?");
        $update->bind_param("iis", $quantity, $user_id, $item_id);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO cart (user_id, item_id, item_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
        $insert->bind_param("issdi", $user_id, $item_id, $item_name, $price, $quantity);
        $insert->execute();
    }

    $count_res = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
    $total_count = $count_res->fetch_assoc()['total'] ?? 0;

    echo json_encode(['status' => 'success', 'total_count' => $total_count]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Dữ liệu không hợp lệ!']);
}
?>