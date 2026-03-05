<?php
//dapat dito evalidate yung mga search result kung saan lilitaw lang sa search result yung mga na tag lang na address or brgy
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

date_default_timezone_set('Asia/Manila');

include 'config.php';

$last_sync = isset($_GET['last_sync']) ? trim($_GET['last_sync']) : '2000-01-01 00:00:00';

$sql = "SELECT id, firstname, middlename, lastname, suffix, address_id, taggedBy, isTagged, updated_at 
        FROM members 
        WHERE updated_at > ? 
        ORDER BY updated_at ASC";

$stmt = $con->prepare($sql);
$stmt->bind_param("s", $last_sync);
$stmt->execute();
$result = $stmt->get_result();

$members = [];
while($row = $result->fetch_assoc()) {
    $members[] = $row;
}


$current_server_time = date('Y-m-d H:i:s');

echo json_encode([
    "status" => "success",
    "last_server_time" => $current_server_time,
    "data" => $members,
    "debug" => [
        "received_last_sync" => $last_sync,
        "count" => count($members)
    ]
]);
?>