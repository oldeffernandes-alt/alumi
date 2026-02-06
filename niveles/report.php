<?php
include '../../config/database.php';
$no=0;

$Q = $con->query("SELECT * FROM t_niveles ORDER BY id_niveles");

echo "<table class='table table-bordered table-striped'>
<thead class='table-primary'>
<tr>
<th>No.</th> <th>ID</th> <th>Naran Nivel</th> <th>Inicial</th> <th>Observasaun</th>
</tr>
</thead>
<tbody>";

while($d=$Q->fetch(PDO::FETCH_LAZY)){
    $no++;
    echo "<tr>
        <td>$no.</td>
        <td>$d->id_niveles</td>
        <td>$d->nrn_niveles</td>
        <td>$d->inc_niveles</td>
        <td>$d->obs_niveles</td>
    </tr>";
}

echo "</tbody></table>";
?>
<button class="print d-none">Print</button>
