<?php
header("Content-Type: application/json");
include 'config.php';

$userId = $_GET['userId'] ?? '';

if (!empty($userId)) {
    // 1. Bilangin muna ang tags ng current user
    $userTagsSql = "SELECT COUNT(*) as tags FROM members WHERE taggedBy = ?";
    $stmt = $con->prepare($userTagsSql);
    $stmt->bind_param("s", $userId);
    $stmt->execute();
    $userTags = $stmt->get_result()->fetch_assoc()['tags'];

    // 2. Bilangin kung ilan ang campaigners na may MAS MARAMING tags kaysa sa kanya
    // Ginagamit ang GROUP BY para makuha ang total ng bawat campaigner
    $rankSql = "SELECT COUNT(*) as higherRankers FROM (
                    SELECT COUNT(*) as total FROM members 
                    WHERE taggedBy IS NOT NULL AND taggedBy != ''
                    GROUP BY taggedBy 
                    HAVING total > ?
                ) as rankTable";
    
    $stmtRank = $con->prepare($rankSql);
    $stmtRank->bind_param("i", $userTags);
    $stmtRank->execute();
    $higherRankers = $stmtRank->get_result()->fetch_assoc()['higherRankers'];

    $finalRank = $higherRankers + 1;

    echo json_encode([
        "status" => "success",
        "rank" => $finalRank,
        "total_campaigners" => "" 
    ]);
}
?>