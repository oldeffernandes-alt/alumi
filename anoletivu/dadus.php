<?php
include '../../config/database.php';
$no=0;

$Q=$con->query("SELECT * FROM t_anoletivu ORDER BY id_anoletivu");

echo "<table class='table table-bordered table-striped'>
<thead class='table-primary'>
<tr>
<th>No.</th> <th>ID</th> <th>Naran Ano-Letivu</th> <th>Observasaun</th> <th>Aksaun</th>
</tr>
</thead>
<tbody>";

while($d=$Q->fetch(PDO::FETCH_LAZY)){
    $no++;
    echo "<tr>
        <td>$no.</td>
        <td>$d->id_anoletivu</td>
        <td>$d->nrn_anoletivu</td>
        <td>$d->obs_anoletivu</td>
        <td>
            <button class='btn btn-primary btnEdit' id='$d->id_anoletivu'><i class='bi bi-pencil'></i></button>
            <button class='btn btn-danger btnApaga' id='$d->id_anoletivu' data-nranal='$d->nrn_anoletivu'><i class='bi bi-trash'></i></button>
        </td>
    </tr>";
}
echo "</tbody></table>";
?>
