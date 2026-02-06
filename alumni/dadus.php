<?php
include '../../config/database.php';

$no = 0;

$Q = $con->query("
    SELECT a.*, d.nrn_departamentu, f.nrn_fakuldade, n.nrn_niveles
    FROM t_alumni a
    LEFT JOIN t_departamentu d ON a.id_departamentu = d.id_departamentu
    LEFT JOIN t_fakuldade f ON d.id_fakuldade = f.id_fakuldade
    LEFT JOIN t_niveles n ON a.id_niveles = n.id_niveles
    ORDER BY a.nrn_alumni
");

echo "<table class='table table-bordered table-striped'>
<thead class='table-primary'>
<tr>
    <th>No.</th>
    <th>ID Alumni</th>
    <th>NRN Alumni</th>
    <th>Sexo</th>
    <th>Fatin Moris</th>
    <th>Data Moris</th>
    <th>Departamentu</th>
    <th>Fakuldade</th>
    <th>Niveles</th>
    <th>Foto</th>
    <th>Observasaun</th>
    <th>Aksaun</th>
</tr>
</thead>
<tbody>";

while ($d = $Q->fetch(PDO::FETCH_LAZY)) {
    $no++;
    echo "<tr>
        <td>$no.</td>
        <td>$d->id_alumni</td>
        <td>$d->nrn_alumni</td>
        <td>$d->sexo</td>
        <td>$d->fatin_moris</td>
        <td>$d->data_moris</td>
        <td>$d->nrn_departamentu</td>
        <td>$d->nrn_fakuldade</td>
        <td>$d->nrn_niveles</td>
        <td><img src='$d->foto_alumni' width='50' height='50'></td>
        <td>$d->obs_alumni</td>
        <td>
            <div class='btn-group'>
                <button class='btn btn-primary btnEdit' id='$d->id_alumni'>
                    <i class='bi bi-pencil'></i>
                </button>
                <button class='btn btn-danger btnApaga' 
                    id='$d->id_alumni' data-naranal='$d->nrn_alumni'>
                    <i class='bi bi-trash'></i>
                </button>
            </div>
        </td>
    </tr>";
}

echo "</tbody></table>";
?>
