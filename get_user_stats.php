<?php
header("Content-Type: application/json");
include 'config.php';

$userId = $_GET['userId'] ?? '';

if (!empty($userId)) {
    // Bilangin kung ilan ang entries sa members kung saan ang taggedBy ay ang logged-in user
    $sql = "SELECT COUNT(*) as userCount FROM members WHERE taggedBy = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    echo json_encode([
        "status" => "success",
        "userCount" => (int)$data['userCount']
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "No User ID provided"]);
}
?>