<?php
include('db.php');

$id = (int) ($_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id <= 0) {
	redirect_with('');
}

$stmt = mysqli_prepare($con, 'SELECT image FROM card_activation WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($row) {
	$stmt = mysqli_prepare($con, 'DELETE FROM card_activation WHERE id = ?');
	mysqli_stmt_bind_param($stmt, 'i', $id);
	mysqli_stmt_execute($stmt);
	delete_image($row['image']);
}

redirect_with('Inscription supprimée.');
