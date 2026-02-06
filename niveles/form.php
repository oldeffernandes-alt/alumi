<?php 
include '../../config/database.php';

$sobre = $_REQUEST['sobre'];

if($sobre=="foun"){
    $id  = "";
    $nrn = "";
    $inc = "";
    $obs = "";
    $asaun = "foun";
}else{
    $Q = $con->prepare("SELECT * FROM t_niveles WHERE id_niveles = :vid");
    $Q->execute(['vid'=>$sobre]);
    $d = $Q->fetch(PDO::FETCH_BOTH);

    $id  = $d['id_niveles'];
    $nrn = $d['nrn_niveles'];
    $inc = $d['inc_niveles'];
    $obs = $d['obs_niveles'];

    $asaun = "renova";
}
?>

<input type="hidden" name="sobre" value="<?=$asaun;?>">
<input type="hidden" name="id" value="<?=$id;?>">

<div class="col-md-12">
    <div class="form-group">
        <label>ID Nivel</label>
        <input type="text" name="txtId" class="form-control" maxlength="1" required value="<?=$id;?>" placeholder="Hatama ID">
    </div>
    <div class="form-group mt-3">
        <label>Naran Nivel</label>
        <input type="text" name="txtNaran" class="form-control" required value="<?=$nrn;?>" placeholder="Naran Nivel">
    </div>
    <div class="form-group mt-3">
        <label>Inicial Nivel</label>
        <input type="text" name="txtInc" class="form-control" required value="<?=$inc;?>" placeholder="Inicial">
    </div>
    <div class="form-group mt-3">
        <label>Observasaun</label>
        <textarea name="txtObs" class="form-control"><?=$obs;?></textarea>
    </div>
</div>
