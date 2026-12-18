<?php
include('db.php');

$id = (int) ($_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id <= 0) {
	redirect_with('');
}

// Image actuelle
$stmt = mysqli_prepare($con, 'SELECT image FROM card_activation WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$current = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$current) {
	redirect_with('Inscription introuvable.');
}

$image = save_uploaded_image();
if ($image === false) {
	redirect_with('Image invalide (JPG, PNG, GIF ou WEBP, 5 Mo max).');
}

$set = implode(', ', array_map(fn($col) => "$col = ?", FIELDS));
$stmt = mysqli_prepare($con, "UPDATE card_activation SET $set, image = ? WHERE id = ?");

$values = form_values();
$values[] = $image ?? $current['image'];
$values[] = $id;
mysqli_stmt_bind_param($stmt, str_repeat('s', count($values) - 1) . 'i', ...$values);
mysqli_stmt_execute($stmt);

// Supprime l'ancienne image si elle a été remplacée
if ($image !== null) {
	delete_image($current['image']);
}

redirect_with('Inscription modifiée avec succès.');
