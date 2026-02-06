<?php 
	include '../../config/database.php';

	$Q = $con->query("
		SELECT d.*, f.nrn_fakuldade 
		FROM t_departamentu d
		LEFT JOIN t_fakuldade f 
			ON d.id_fakuldade = f.id_fakuldade
	");

	$no = 0;
	while ($d = $Q->fetch(PDO::FETCH_LAZY)) {
		$no++;
		echo "<tr>
			<td>$no.</td>
			<td>$d->id_departamentu</td>
			<td>$d->nrn_departamentu</td>
			<td>$d->inc_departamentu</td>
			<td>$d->nrn_fakuldade</td>
			<td>$d->obs_departamentu</td>
			<td>
				<div class='btn-group'>
					<button class='btn btn-primary btnEdit' id='$d->id_departamentu'>
						<i class='bi bi-pencil'></i>
					</button>
					<button class='btn btn-danger btnApaga'
						id='$d->id_departamentu'
						data-narandp='$d->nrn_departamentu'>
						<i class='bi bi-trash'></i>
					</button>
				</div>
			</td>
		</tr>";
	}
?>
