<?php
// Connexion à la base de données
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
	$con = mysqli_connect('localhost', 'root', '', 'user');
	mysqli_set_charset($con, 'utf8mb4');
} catch (mysqli_sql_exception $ex) {
	http_response_code(500);
	exit('Connexion à la base de données impossible.');
}

const UPLOAD_DIR = 'upload_images/';
const ALLOWED_IMAGE_TYPES = [
	'image/jpeg' => 'jpg',
	'image/png'  => 'png',
	'image/gif'  => 'gif',
	'image/webp' => 'webp',
];

// Champs du formulaire => colonnes de la table
const FIELDS = [
	'card_no'         => 'u_card',
	'user_first_name' => 'u_f_name',
	'user_last_name'  => 'u_l_name',
	'user_father'     => 'u_father',
	'user_mother'     => 'u_mother',
	'user_aadhar'     => 'u_aadhar',
	'user_dob'        => 'u_birthday',
	'user_gender'     => 'u_gender',
	'user_email'      => 'u_email',
	'user_phone'      => 'u_phone',
	'dist'            => 'u_dist',
	'village'         => 'u_village',
	'police_station'  => 'u_police',
	'pincode'         => 'u_pincode',
	'family'          => 'u_family',
	'staff_id'        => 'staff_id',
];

const GENDERS = ['Male' => 'Homme', 'Female' => 'Femme', 'Other' => 'Autre'];

// Échappe une valeur pour l'affichage HTML
function e($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Récupère les valeurs du formulaire dans l'ordre de FIELDS
function form_values()
{
	$values = [];
	foreach (array_keys(FIELDS) as $field) {
		$values[] = trim($_POST[$field] ?? '');
	}
	return $values;
}

// Enregistre l'image envoyée. Retourne le nom du fichier, null si aucune image, ou false si invalide.
function save_uploaded_image()
{
	if (empty($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
		return null;
	}
	if ($_FILES['image']['error'] !== UPLOAD_ERR_OK || $_FILES['image']['size'] > 5 * 1024 * 1024) {
		return false;
	}

	$mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);
	if (!isset(ALLOWED_IMAGE_TYPES[$mime])) {
		return false;
	}

	if (!is_dir(UPLOAD_DIR)) {
		mkdir(UPLOAD_DIR, 0755, true);
	}

	$name = bin2hex(random_bytes(8)) . '.' . ALLOWED_IMAGE_TYPES[$mime];
	if (!move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $name)) {
		return false;
	}
	return $name;
}

function delete_image($name)
{
	$path = UPLOAD_DIR . basename((string) $name);
	if ($name !== '' && $name !== null && is_file($path)) {
		unlink($path);
	}
}

function redirect_with($message)
{
	header('Location: index.php?msg=' . urlencode($message));
	exit;
}
