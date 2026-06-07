<?php
header('Content-Type: application/json');
include 'includes/db.php';

$ids = isset($_GET['ids']) ? explode(',', $_GET['ids']) : [];
$ids = array_map('intval', $ids);

if (empty($ids)) {
    echo json_encode([]);
    exit;
}

$id_list = implode(',', $ids);
$sql = "SELECT id, name, type, region, location, phone, email, website FROM universities WHERE id IN ($id_list)";
$result = $conn->query($sql);

$universities = [];
while ($row = $result->fetch_assoc()) {
    $universities[] = $row;
}

echo json_encode($universities);
?>
