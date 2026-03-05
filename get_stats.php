<?php
header("Content-Type: application/json");
include 'config.php'; 

try {
    // 1. Total Population
    $total = $con->query("SELECT COUNT(*) as c FROM members")->fetch_assoc()['c'];

    // 2. Breakdown by Tag
    // 1 = Yes, 0 = No, 2 = Undecided (Adjust numbers if your DB uses different IDs)
    $yes = $con->query("SELECT COUNT(*) as c FROM members WHERE isTagged = 1")->fetch_assoc()['c'];
    $no = $con->query("SELECT COUNT(*) as c FROM members WHERE isTagged = 2")->fetch_assoc()['c'];
    $undecided = $con->query("SELECT COUNT(*) as c FROM members WHERE isTagged = 3")->fetch_assoc()['c'];

    $taggedCount = $yes + $no + $undecided;
    $pendingCount = $total - $taggedCount;

    echo json_encode([
        "status" => "success",
        "total" => (int)$total,
        "yes" => (int)$yes,
        "no" => (int)$no,
        "undecided" => (int)$undecided,
        "pending" => (int)$pendingCount,
        "percentage" => ($total > 0) ? round(($taggedCount / $total) * 100, 1) : 0
    ]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>