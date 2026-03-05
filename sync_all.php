<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
date_default_timezone_set('Asia/Manila');

try {
    include 'config.php';

    $last_sync = isset($_GET['last_sync']) ? trim($_GET['last_sync']) : '2000-01-01 00:00:00';
    
    // --- PAGINATION LOGIC ---
    // Pag-offset: Saan magsisimula (Default: 0)
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    // Limit: Ilang records kada batch (5000 para safe sa RAM)
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5000;

    $response = [];

    // Pinag-isang function para sa updates na may Pagination
    function getUpdatesPaginated($con, $table, $last_sync, $offset, $limit) {
        // Nagdagdag tayo ng LIMIT at OFFSET sa SQL
        $sql = "SELECT * FROM $table WHERE updated_at > ? ORDER BY updated_at ASC LIMIT ? OFFSET ?";
        $stmt = $con->prepare($sql);
        if (!$stmt) {
            throw new Exception("SQL Error on table $table: " . $con->error);
        }
        $stmt->bind_param("sii", $last_sync, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // A. MEMBERS - Ito ang table na madalas mag-OOM kaya kailangan ng pagination
    $response['members'] = getUpdatesPaginated($con, 'members', $last_sync, $offset, $limit);

    // B. SMALL TABLES - Ipadala lang ito sa unang request (offset 0) para makatipid sa data
    if ($offset === 0) {
        $response['users'] = getUpdatesPaginated($con, 'users', $last_sync, 0, 1000);
        $response['survey_logs'] = getUpdatesPaginated($con, 'survey_logs', $last_sync, 0, 1000);
        $response['survey_assigned_users'] = getUpdatesPaginated($con, 'survey_assigned_users', $last_sync, 0, 1000);
    } else {
        $response['users'] = [];
        $response['survey_logs'] = [];
        $response['survey_assigned_users'] = [];
    }

    echo json_encode([
        "status" => "success",
        "last_server_time" => date('Y-m-d H:i:s'),
        "offset_sent" => $offset,
        "limit_used" => $limit,
        "tables" => $response
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage(),
        "last_server_time" => date('Y-m-d H:i:s')
    ]);
}