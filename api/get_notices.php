<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$result = mysqli_query($conn, "SELECT title, category, message, created_at FROM notices ORDER BY id DESC LIMIT 5");
$notices = [];
while ($row = mysqli_fetch_assoc($result)) {
    $notices[] = $row;
}
echo json_encode($notices);
?>