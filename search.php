<?php
    header("Content-Type: application/json");
    include 'config.php'; 

    $searchTerm = $_POST['searchTerm'] ?? '';
    $sql = "SELECT id, lastname, firstname, isTagged  FROM members WHERE lastname LIKE ? LIMIT 7";

    try {
        $stmt = $con->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $con->error);
        }

        $likeTerm = "%" . $searchTerm . "%";
        $stmt->bind_param("s", $likeTerm);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode([
            "status" => "success",
            "count" => count($data),
            "data" => $data 
        ]);

    } catch (Exception $e) {
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
    } finally {
        if (isset($stmt)) $stmt->close();
        $con->close();
    }
?>