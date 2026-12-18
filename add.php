<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	redirect_with('');
}

$image = save_uploaded_image();
if ($image === false) {
	redirect_with('Image invalide (JPG, PNG, GIF ou WEBP, 5 Mo max).');
}

$columns = implode(', ', FIELDS);
$placeholders = implode(', ', array_fill(0, count(FIELDS), '?'));
$stmt = mysqli_prepare(
	$con,
	"INSERT INTO card_activation ($columns, image, uploaded) VALUES ($placeholders, ?, NOW())"
);

$values = form_values();
$values[] = $image ?? '';
mysqli_stmt_bind_param($stmt, str_repeat('s', count($values)), ...$values);
mysqli_stmt_execute($stmt);

redirect_with('Inscription ajoutée avec succès.');
