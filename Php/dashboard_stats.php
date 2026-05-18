<?php
header('Content-Type: application/json');

$conn = mysqli_connect("localhost", "root", "", "ss");

if (!$conn) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$stats = [
    "total" => 0,
    "new" => 0,
    "active" => 0,
    "cancel" => 0,
    "inProgress" => 0
];

$result = mysqli_query($conn, "SELECT status, COUNT(*) AS total FROM app GROUP BY status");

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $status = strtolower(trim($row["status"]));
        $count = (int) $row["total"];
        $stats["total"] += $count;

        if ($status === "new") {
            $stats["new"] = $count;
        } elseif ($status === "active") {
            $stats["active"] = $count;
        } elseif ($status === "cancel") {
            $stats["cancel"] = $count;
        } elseif ($status === "in progress") {
            $stats["inProgress"] = $count;
        }
    }
}

mysqli_close($conn);
echo json_encode($stats);
?>
