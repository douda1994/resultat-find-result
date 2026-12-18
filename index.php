<?php
include('db.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<title>Liste téléphonique</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
<style>
  /* ===== General ===== */
  body {
    background-color: #0d1b2a;
    color: #e0e0e0;
    font-family: 'Segoe UI', sans-serif;
  }

  /* ===== Title ===== */
  h2.text-center {
    color: #4fc3f7;
    font-weight: bold;
    letter-spacing: 2px;
    margin-bottom: 20px;
    text-transform: uppercase;
    border-bottom: 2px solid #1565c0;
    padding-bottom: 10px;
  }

  /* ===== Container ===== */
  .container {
    background-color: #112240;
    padding: 30px;
    border-radius: 12px;
    margin-top: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.5);
  }

  /* ===== Buttons ===== */
  .btn-primary {
    background-color: #1565c0;
    border-color: #1565c0;
  }
  .btn-primary:hover {
    background-color: #0d47a1;
    border-color: #0d47a1;
  }
  .btn-success {
    background-color: #00897b;
    border-color: #00897b;
  }
  .btn-warning {
    background-color: #f57f17;
    border-color: #f57f17;
  }
  .btn-danger {
    background-color: #c62828;
    border-color: #c62828;
  }

  /* ===== Table ===== */
  .table {
    color: #e0e0e0;
    border-color: #1565c0;
  }
  .table thead tr {
    background-color: #1565c0;
    color: #ffffff;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 1px;
  }
  .table-bordered {
    border: 1px solid #1565c0;
  }
  .table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #0a1929;
  }
  .table-striped > tbody > tr:nth-of-type(even) {
    background-color: #112240;
  }
  .table-hover > tbody > tr:hover {
    background-color: #1a3a5c;
    color: #4fc3f7;
  }
  td, th {
    border-color: #1e3a5f !important;
    vertical-align: middle !important;
  }

  /* ===== Modal ===== */
  .modal-content {
    background-color: #112240;
    color: #e0e0e0;
    border: 1px solid #1565c0;
    border-radius: 10px;
  }
  .modal-header {
    background-color: #1565c0;
    border-radius: 10px 10px 0 0;
  }
  .modal-title {
    color: #ffffff;
    font-weight: bold;
  }
  .modal-footer {
    border-top: 1px solid #1e3a5f;
  }
  .close {
    color: #ffffff;
    opacity: 1;
  }

  /* ===== Form ===== */
  .form-control {
    background-color: #0d1b2a;
    color: #e0e0e0;
    border: 1px solid #1565c0;
    border-radius: 6px;
  }
  .form-control:focus {
    border-color: #4fc3f7;
    box-shadow: 0 0 5px rgba(79,195,247,0.4);
    background-color: #0a1929;
    color: #ffffff;
  }
  label {
    color: #90caf9;
    font-weight: 600;
  }

  /* ===== HR ===== */
  hr {
    border-color: #1565c0;
  }

  /* ===== DataTable ===== */
  .dataTables_wrapper .dataTables_filter input {
    background-color: #0d1b2a;
    color: #e0e0e0;
    border: 1px solid #1565c0;
    border-radius: 6px;
    padding: 4px 8px;
  }
  .dataTables_wrapper .dataTables_length select {
    background-color: #0d1b2a;
    color: #e0e0e0;
    border: 1px solid #1565c0;
    border-radius: 6px;
  }
  .dataTables_wrapper .dataTables_info,
  .dataTables_wrapper .dataTables_paginate {
    color: #90caf9;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button {
    color: #90caf9 !important;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #1565c0 !important;
    color: #fff !important;
    border-radius: 4px;
  }

  /* ===== Alerts / Profile / Print ===== */
  .alert-info {
    background-color: #0a1929;
    border-color: #1565c0;
    color: #4fc3f7;
  }
  .profile-photo {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #1565c0;
    margin-bottom: 10px;
  }
  .profile-photo.small { width: 60px; height: 60px; }
  .text-muted { color: #78909c; }
  .toolbar { margin-bottom: 10px; }
  .toolbar .btn { margin-right: 5px; }
  @media print {
    body, .container { background: #fff !important; color: #000 !important; box-shadow: none; }
    .no-print, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info { display: none !important; }
    .table thead tr { background: #ddd !important; color: #000 !important; }
    .table td, .table th { color: #000 !important; background: #fff !important; }
  }
</style>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<?php
// Affiche les champs du formulaire (ajout ou modification)
function render_form_fields(array $row = [])
{
	$v = fn($col) => e($row[$col] ?? '');
	$gender = $row['u_gender'] ?? '';
	if ($gender === 'Autre') { $gender = 'Other'; }
	?>
	<div class="row">
		<div class="form-group col-md-6">
			<label>Carte identité *</label>
			<input type="text" class="form-control" name="card_no" maxlength="12" value="<?= $v('u_card') ?>" required>
		</div>
		<div class="form-group col-md-6">
			<label>Téléphone *</label>
			<input type="tel" class="form-control" name="user_phone" maxlength="10" pattern="[0-9+ ]{6,10}" value="<?= $v('u_phone') ?>" required>
		</div>
	</div>
	<div class="row">
		<div class="form-group col-md-6">
			<label>Prénom *</label>
			<input type="text" class="form-control" name="user_first_name" value="<?= $v('u_f_name') ?>" required>
		</div>
		<div class="form-group col-md-6">
			<label>Nom *</label>
			<input type="text" class="form-control" name="user_last_name" value="<?= $v('u_l_name') ?>" required>
		</div>
	</div>
	<div class="row">
		<div class="form-group col-md-6">
			<label>Nom du père</label>
			<input type="text" class="form-control" name="user_father" value="<?= $v('u_father') ?>">
		</div>
		<div class="form-group col-md-6">
			<label>Nom de la mère</label>
			<input type="text" class="form-control" name="user_mother" maxlength="30" value="<?= $v('u_mother') ?>">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-md-6">
			<label>Email</label>
			<input type="email" class="form-control" name="user_email" value="<?= $v('u_email') ?>">
		</div>
		<div class="form-group col-md-6">
			<label>Téléphone 2</label>
			<input type="tel" class="form-control" name="user_aadhar" maxlength="12" value="<?= $v('u_aadhar') ?>">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-md-6">
			<label>Sexe</label>
			<select name="user_gender" class="form-control">
				<option value="">Choisir...</option>
				<?php foreach (GENDERS as $value => $label): ?>
					<option value="<?= $value ?>" <?= $gender === $value ? 'selected' : '' ?>><?= $label ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="form-group col-md-6">
			<label>Date de naissance</label>
			<input type="date" class="form-control" name="user_dob" value="<?= $v('u_birthday') ?>">
		</div>
	</div>
	<div class="form-group">
		<label>Spécialité</label>
		<textarea class="form-control" name="family" rows="2"><?= $v('u_family') ?></textarea>
	</div>
	<div class="row">
		<div class="form-group col-md-6">
			<label>Lieu</label>
			<input type="text" class="form-control" name="village" value="<?= $v('u_village') ?>">
		</div>
		<div class="form-group col-md-6">
			<label>Niveau</label>
			<input type="text" class="form-control" name="police_station" value="<?= $v('u_police') ?>">
		</div>
	</div>
	<div class="row">
		<div class="form-group col-md-6">
			<label>Section</label>
			<input type="text" class="form-control" name="dist" value="<?= $v('u_dist') ?>">
		</div>
		<div class="form-group col-md-6">
			<label>Code postal</label>
			<input type="text" class="form-control" name="pincode" value="<?= $v('u_pincode') ?>">
		</div>
	</div>
	<div class="form-group">
		<label>Identifiant du personnel</label>
		<input type="text" class="form-control" name="staff_id" maxlength="12" value="<?= $v('staff_id') ?>">
	</div>
	<div class="form-group">
		<label>Photo <small class="text-muted">(JPG, PNG, GIF, WEBP – 5 Mo max)</small></label>
		<input type="file" name="image" class="form-control" accept="image/*">
		<?php if (!empty($row['image'])): ?>
			<img src="<?= UPLOAD_DIR . e($row['image']) ?>" class="profile-photo small" alt="" style="margin-top:8px">
		<?php endif; ?>
	</div>
	<?php
}

$rows = mysqli_fetch_all(mysqli_query($con, 'SELECT * FROM card_activation ORDER BY id DESC'), MYSQLI_ASSOC);
$msg = $_GET['msg'] ?? '';
?>
<body>

<div class="container">
	<h2 class="text-center">Liste téléphonique</h2>

	<?php if ($msg !== ''): ?>
		<div class="alert alert-info alert-dismissible no-print">
			<button type="button" class="close" data-dismiss="alert">&times;</button>
			<?= e($msg) ?>
		</div>
	<?php endif; ?>

	<div class="toolbar no-print clearfix">
		<a href="javascript:history.back()" class="btn btn-primary"><i class="fa fa-arrow-circle-left"></i> Retour</a>
		<button class="btn btn-primary" type="button" data-toggle="modal" data-target="#addModal">
			<i class="fa fa-plus"></i> Nouvelle inscription
		</button>
		<div class="pull-right">
			<form method="post" action="export.php" style="display:inline">
				<button type="submit" class="btn btn-success"><i class="fa fa-file-excel-o"></i> Exporter Excel</button>
			</form>
			<button type="button" class="btn btn-success" onclick="window.print()"><i class="fa fa-print"></i> Imprimer</button>
		</div>
	</div>
	<hr class="no-print">

	<table class="table table-bordered table-striped table-hover" id="myTable">
		<thead>
			<tr>
				<th class="text-center">N°</th>
				<th class="text-center">Nom</th>
				<th class="text-center">Carte identité</th>
				<th class="text-center">Téléphone</th>
				<th class="text-center">Staff Id</th>
				<th class="text-center no-print">Actions</th>
			</tr>
		</thead>
		<tbody>
		<?php foreach ($rows as $i => $row): $id = (int) $row['id']; ?>
			<tr>
				<td class="text-center"><?= $i + 1 ?></td>
				<td><?= e($row['u_f_name'] . ' ' . $row['u_l_name']) ?></td>
				<td><?= e($row['u_card']) ?></td>
				<td><?= e($row['u_phone']) ?></td>
				<td class="text-center"><?= e($row['staff_id']) ?></td>
				<td class="text-center no-print" style="white-space:nowrap">
					<button class="btn btn-success btn-sm" data-toggle="modal" data-target="#view<?= $id ?>" title="Voir"><i class="fa fa-address-card-o"></i></button>
					<button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit<?= $id ?>" title="Modifier"><i class="fa fa-pencil-square-o"></i></button>
					<button class="btn btn-danger btn-sm delete-btn" data-id="<?= $id ?>" data-name="<?= e($row['u_f_name'] . ' ' . $row['u_l_name']) ?>" title="Supprimer"><i class="fa fa-trash-o"></i></button>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>

<!-- Modal ajout -->
<div id="addModal" class="modal fade" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form action="add.php" method="POST" enctype="multipart/form-data">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<center><img src="https://etoile-formation.com/wp-content/uploads/2022/05/logo-blanc.png.jpg" width="300" height="80" alt=""></center>
					<h4 class="modal-title text-center">Nouvelle inscription</h4>
				</div>
				<div class="modal-body">
					<?php render_form_fields(); ?>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Enregistrer</button>
					<button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal suppression (unique, rempli en JS) -->
<div id="deleteModal" class="modal fade" role="dialog">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<form action="delete.php" method="POST">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title">Confirmer la suppression</h4>
				</div>
				<div class="modal-body">
					Voulez-vous vraiment supprimer <strong id="deleteName"></strong> ?
					<input type="hidden" name="id" id="deleteId">
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-danger"><i class="fa fa-trash-o"></i> Supprimer</button>
					<button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
				</div>
			</form>
		</div>
	</div>
</div>

<?php foreach ($rows as $row): $id = (int) $row['id']; ?>
<!-- Modal profil -->
<div class="modal fade" id="view<?= $id ?>" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title"><i class="fa fa-user-circle-o"></i> Profil</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-4 text-center">
						<?php if (!empty($row['image'])): ?>
							<img src="<?= UPLOAD_DIR . e($row['image']) ?>" class="profile-photo" alt="">
						<?php else: ?>
							<i class="fa fa-user-circle-o" style="font-size:120px;color:#1565c0"></i>
						<?php endif; ?>
						<p><i class="fa fa-id-card"></i> <?= e($row['u_card']) ?></p>
						<p><i class="fa fa-phone"></i> <?= e($row['u_phone']) ?></p>
						<p class="text-muted"><small>Inscrit le <?= e($row['uploaded']) ?></small></p>
					</div>
					<div class="col-sm-8">
						<h3 style="color:#4fc3f7;margin-top:0"><?= e($row['u_f_name'] . ' ' . $row['u_l_name']) ?></h3>
						<p><strong>Père :</strong> <?= e($row['u_father']) ?></p>
						<p><strong>Mère :</strong> <?= e($row['u_mother']) ?></p>
						<p><strong>Téléphone 2 :</strong> <?= e($row['u_aadhar']) ?></p>
						<p><i class="fa fa-venus-mars"></i> <?= e(GENDERS[$row['u_gender']] ?? $row['u_gender']) ?>
							&nbsp; <i class="fa fa-birthday-cake"></i> <?= e($row['u_birthday']) ?></p>
						<p><i class="fa fa-envelope-o"></i> <?= e($row['u_email']) ?></p>
						<p><strong>Spécialité :</strong> <?= nl2br(e($row['u_family'])) ?></p>
						<p><strong>Lieu :</strong> <?= e($row['u_village']) ?> &nbsp; <strong>Niveau :</strong> <?= e($row['u_police']) ?></p>
						<p><strong>Section :</strong> <?= e($row['u_dist']) ?> &nbsp; <strong>Code postal :</strong> <?= e($row['u_pincode']) ?></p>
						<p><strong>Staff Id :</strong> <?= e($row['staff_id']) ?></p>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal modification -->
<div id="edit<?= $id ?>" class="modal fade" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form action="edit.php" method="POST" enctype="multipart/form-data">
				<input type="hidden" name="id" value="<?= $id ?>">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title">Modifier l'inscription</h4>
				</div>
				<div class="modal-body">
					<?php render_form_fields($row); ?>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Enregistrer</button>
					<button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
				</div>
			</form>
		</div>
	</div>
</div>
<?php endforeach; ?>

<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script>
	$(function () {
		$('#myTable').DataTable({
			order: [[0, 'asc']],
			columnDefs: [{ orderable: false, targets: -1 }],
			language: {
				search: 'Rechercher :',
				lengthMenu: 'Afficher _MENU_ lignes',
				info: '_START_ à _END_ sur _TOTAL_ inscriptions',
				infoEmpty: 'Aucune inscription',
				infoFiltered: '(filtré sur _MAX_)',
				zeroRecords: 'Aucun résultat trouvé',
				emptyTable: 'Aucune inscription pour le moment',
				paginate: { first: 'Premier', last: 'Dernier', next: 'Suivant', previous: 'Précédent' }
			}
		});

		// Le bouton est dans le tableau : on délègue pour que ça marche aussi après pagination
		$('#myTable').on('click', '.delete-btn', function () {
			$('#deleteId').val($(this).data('id'));
			$('#deleteName').text($(this).data('name'));
			$('#deleteModal').modal('show');
		});
	});
</script>

</body>
</html>
