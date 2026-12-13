<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$sid = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT att_date, status FROM attendance WHERE student_id = ? ORDER BY att_date DESC");
mysqli_stmt_bind_param($stmt, "i", $sid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}
echo json_encode($data);
?>