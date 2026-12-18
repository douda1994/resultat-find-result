<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: index.php');
	exit;
}

$result = mysqli_query($con, 'SELECT * FROM card_activation ORDER BY id DESC');

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename=Liste_inscriptions_' . date('Y-m-d') . '.xls');

echo "\xEF\xBB\xBF"; // BOM pour que Excel lise bien les accents
echo '<table border="1"><tr>';
$headers = ['N°', 'Carte identité', 'Prénom', 'Nom', 'Père', 'Mère', 'Téléphone', 'Téléphone 2',
	'Sexe', 'Date de naissance', 'Email', 'Spécialité', 'Lieu', 'Niveau', 'Section',
	'Code postal', 'Staff Id', "Date d'inscription"];
foreach ($headers as $h) {
	echo '<th>' . e($h) . '</th>';
}
echo '</tr>';

$i = 0;
while ($row = mysqli_fetch_assoc($result)) {
	$cells = [++$i, $row['u_card'], $row['u_f_name'], $row['u_l_name'], $row['u_father'],
		$row['u_mother'], $row['u_phone'], $row['u_aadhar'],
		GENDERS[$row['u_gender']] ?? $row['u_gender'], $row['u_birthday'], $row['u_email'],
		$row['u_family'], $row['u_village'], $row['u_police'], $row['u_dist'],
		$row['u_pincode'], $row['staff_id'], $row['uploaded']];
	echo '<tr>';
	foreach ($cells as $c) {
		// style texte pour garder les zéros au début des numéros
		echo '<td style="mso-number-format:\'\@\'">' . e($c) . '</td>';
	}
	echo '</tr>';
}
echo '</table>';
