<?php 
	include '../../config/database.php';
	$Q = $con->query("SELECT * FROM t_fakuldade");
	$no=0;
	while ($d = $Q->fetch(PDO::FETCH_LAZY)) {
		$no++;
	echo "<tr>
		<td> $no. </td>
		<td>$d->id_fakuldade </td> 
		<td>$d->nrn_fakuldade </td> 
		<td>$d->inc_fakuldade </td> 
		<td>$d->obs_fakuldade </td> 
		<td>
			<div class='btn-group'>
			<button class='btn btn-primary btnEdit' id='$d->id_fakuldade'> 
			<i class='bi bi-pencil'></i>
			</button>
			<button class='btn btn-danger btnApaga' 
			id='$d->id_fakuldade' data-naranfk='$d->nrn_fakuldade'> 
			<i class='bi bi-trash'></i>
			</button>
			</div>
		</td> 
	</tr>";
	}
?>