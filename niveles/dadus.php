<?php
include '../../config/database.php';
$no=0;

$Q = $con->query("SELECT * FROM t_niveles ORDER BY id_niveles");

echo "<table class='table table-bordered table-striped'>
<thead class='table-primary'>
<tr>
<th>No.</th> <th>ID</th> <th>Naran Nivel</th> <th>Inicial</th> <th>Observasaun</th> <th>Aksaun</th>
</tr>
</thead>
<tbody>";

while($d = $Q->fetch(PDO::FETCH_LAZY)){
    $no++;
    echo "<tr>
        <td>$no.</td>
        <td>$d->id_niveles</td>
        <td>$d->nrn_niveles</td>
        <td>$d->inc_niveles</td>
        <td>$d->obs_niveles</td>
        <td>
            <button class='btn btn-primary btnEdit' id='$d->id_niveles'><i class='bi bi-pencil'></i></button>
            <button class='btn btn-danger btnApaga' id='$d->id_niveles' data-narniv='$d->nrn_niveles'><i class='bi bi-trash'></i></button>
        </td>
    </tr>";
}

echo "</tbody></table>";
?>
