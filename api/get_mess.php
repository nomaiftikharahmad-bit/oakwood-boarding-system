<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$day = isset($_GET['day']) ? trim($_GET['day']) : '';
$stmt = mysqli_prepare($conn, "SELECT day, breakfast, lunch, dinner FROM mess_menu WHERE day = ?");
mysqli_stmt_bind_param($stmt, "s", $day);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);

echo json_encode($row ? $row : ["error" => "Menu not found for selected day."]);
?>