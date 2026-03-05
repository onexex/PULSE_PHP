<?php
// Force JSON header at the very top
header("Content-Type: application/json");

// I-off ang pag-display ng errors sa output para hindi makahalo sa JSON
ini_set('display_errors', 0); 
error_reporting(E_ALL); 

include 'config.php'; 

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    $lat  = isset($_POST['lat'])  ? (float) $_POST['lat']  : null;
    $long = isset($_POST['long']) ? (float) $_POST['long'] : null;

    if (!$user || !$pass) {
        throw new Exception("Username or password cannot be empty");
    }

    // FIX 1: Isama ang 'name' sa SELECT query
    $stmt = $con->prepare("SELECT id, email, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("User not found");
    }

    $userData = $result->fetch_assoc();

    if (!password_verify($pass, $userData['password'])) {
        throw new Exception("Incorrect password");
    }

    // Update login coordinates
    $update = $con->prepare("UPDATE users SET last_login_lat = ?, last_login_long = ? WHERE email = ?");
    $update->bind_param("dds", $lat, $long, $user);
    $update->execute();

    // FIX 2: Malinis na JSON Output
    echo json_encode([
        "status"  => "success",
        "message" => "Welcome " . $userData['name'],
        "userId"  => $userData['id'],
        "user"    => [
            "id"    => $userData['id'],
            "email" => $userData['email'],
            "name"  => $userData['name'] ?? 'User' // Fallback kung null ang name
        ]
    ]);

} catch (Throwable $e) {
    // Para sa Flutter, mas mainam ang 200 status pero may status => error
    // para hindi mag-trigger ng generic catch sa HTTP client agad
    http_response_code(200); 
    echo json_encode([
        "status"  => "error",
        "message" => $e->getMessage()
    ]);
}