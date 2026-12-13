<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$sid = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT month, amount, status FROM fees WHERE student_id = ?");
mysqli_stmt_bind_param($stmt, "i", $sid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$fees = [];
while ($row = mysqli_fetch_assoc($res)) {
    $fees[] = $row;
}
echo json_encode($fees);
?>