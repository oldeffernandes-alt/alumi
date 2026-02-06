<?php
include '../../config/database.php';
$no=0;

$Q=$con->query("SELECT * FROM t_anoletivu ORDER BY id_anoletivu");

echo "<table class='table table-bordered table-striped'>
<thead class='table-primary'>
<tr>
<th>No.</th> <th>ID</th> <th>Naran Ano-Letivu</th> <th>Observasaun</th>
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
    </tr>";
}
echo "</tbody></table>";
?>
<button class="print d-none">Print</button>
