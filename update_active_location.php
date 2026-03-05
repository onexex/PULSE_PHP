<?php
header("Content-Type: application/json");
include 'config.php';

$userId = $_POST['userId'] ?? ''; 
$lat    = $_POST['lat'] ?? '0.0';
$long   = $_POST['long'] ?? '0.0';

if (!empty($userId)) {
    // Ginamit ko ang EmpUN dito base sa login method mo
    $sql = "UPDATE empdetails SET 
            last_login_lat = ?, 
            last_login_long = ? 
            WHERE Seq_ID  = ?"; 
            
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sss", $lat, $long, $userId);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                "status" => "success", 
                "message" => "Location updated for $userId"
            ]);
        } else {
            echo json_encode([
                "status" => "error", 
                "message" => "Query ok but no record matched for $userId. Check if EmpUN exists."
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error", 
            "message" => $stmt->error
        ]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "UserId is missing"]);
}
?>