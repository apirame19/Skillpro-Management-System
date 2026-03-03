<?php
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$result = $conn->query("SELECT title, description, event_date FROM events");
$events = [];

while($row = $result->fetch_assoc()){
    $events[] = [
        'title' => $row['title'],
        'start' => $row['event_date'],
        'description' => $row['description']
    ];
}

header('Content-Type: application/json');
echo json_encode($events);
?>
