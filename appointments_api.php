<?php
include 'db.php';

$sql = "SELECT id, title, start, end FROM appointments";
$result = $conn->query($sql);

$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'start' => $row['start'],
        'end' => $row['end']
    ];
}

header('Content-Type: application/json');
echo json_encode($events);
