<?php
header("Content-Type: application/json");
date_default_timezone_set('Asia/Manila');

include 'config.php'; 

// Kunin ang data mula sa Flutter (Step 1: Push)
$id = $_POST['id'] ?? '';
$status = $_POST['status'] ?? ''; 
$taggedBy = $_POST['taggedBy'] ?? ''; 
$log_id = $_POST['log_id'] ?? '';
$remote_updated_at = $_POST['updated_at'] ?? ''; 

if (!empty($id) && !empty($status) && !empty($remote_updated_at)) {
    
    $sql = "UPDATE members SET 
                isTagged = ?, 
                taggedBy = ?, 
                log_id = ?, 
                updated_at = ? 
            WHERE id = ? 
            AND (updated_at < ? OR updated_at IS NULL)";
            
    $stmt = $con->prepare($sql);
    
    // Bind parameters (isssis): int, string, string, string, int, string
    $stmt->bind_param("isssis", $status, $taggedBy, $log_id, $remote_updated_at, $id, $remote_updated_at);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                "status" => "success", 
                "message" => "Record $id successfully synced and updated."
            ]);
        } else {
            // Ibig sabihin may mas bago nang data sa server (multi-user protection)
            echo json_encode([
                "status" => "success", 
                "message" => "Sync skipped for $id: Server already has more recent data."
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error", 
            "message" => "SQL Error: " . $stmt->error
        ]);
    }
} else {
    echo json_encode([
        "status" => "error", 
        "message" => "Incomplete sync data received."
    ]);
}
?>