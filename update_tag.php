<?php
header("Content-Type: application/json");
date_default_timezone_set('Asia/Manila');

include 'config.php'; 

$id = $_POST['id'] ?? '';
$status = $_POST['status'] ?? ''; 
$taggedBy = $_POST['taggedBy'] ?? ''; 
$log_id = $_POST['log_id'] ?? '';
 


// Dito na tayo kukuha ng oras sa PHP side (Server Time)
$latestdate = date("Y-m-d H:i:s"); 

if (!empty($id) && !empty($taggedBy)) {
     
    // SQL query structure
    $sql = "UPDATE members SET isTagged = ?, taggedBy = ?, survey_log_id = ?, updated_at = ? WHERE id = ?";
    $stmt = $con->prepare($sql);
    
    // EXPLANATION NG BIND_PARAM TYPES:
    // ? (isTagged)  -> i (integer)
    // ? (taggedBy)  -> s (string)
    // ? (log_id)    -> s (string)
    // ? (updated_at)-> s (string)
    // ? (id)        -> i (integer)
    // KAYA DAPAT: "isssi"
    
    $stmt->bind_param("isssi", $status, $taggedBy, $log_id, $latestdate, $id);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success", 
            "message" => "Server time updated: " . $latestdate
        ]);
    } else {
        echo json_encode([
            "status" => "error", 
            "message" => "Database update failed: " . $stmt->error
        ]);
    }
} else {
    echo json_encode([
        "status" => "error", 
        "message" => "Missing Voter ID or Campaigner ID"
    ]);
}
?>