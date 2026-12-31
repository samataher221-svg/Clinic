<?php
require_once "../config/db.php";

header("Content-Type: application/json; charset=UTF-8");

// إخفاء أي Errors HTML
error_reporting(0);
ini_set('display_errors', 0);

$response = [];

if (isset($_GET['query'])) {

    $search = trim($_GET['query']);
    $type   = $_GET['type'] ?? 'all';

    if (empty($search)) {
        echo json_encode([]);
        exit;
    }

    if ($type === "name") {
        $sql = "SELECT * FROM patients WHERE name LIKE ? ORDER BY id DESC";
    } elseif ($type === "id") {
        $sql = "SELECT * FROM patients WHERE id LIKE ? ORDER BY id DESC";
    } else {
        $sql = "SELECT * FROM patients 
                WHERE name LIKE ? OR id LIKE ? 
                ORDER BY id DESC";
    }

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode([]);
        exit;
    }

    $searchParam = "%$search%";

    if ($type === "all") {
        $stmt->bind_param("ss", $searchParam, $searchParam);
    } else {
        $stmt->bind_param("s", $searchParam);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $response[] = $row;
    }

    echo json_encode($response);
    exit;
}

echo json_encode([]);