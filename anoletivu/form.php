<?php
include '../../config/database.php';

$sobre = $_REQUEST['sobre'];
if($sobre=="foun"){
    $id  = "";
    $nrn = "";
    $obs = "";
    $asaun="foun";
}else{
    $Q=$con->prepare("SELECT * FROM t_anoletivu WHERE id_anoletivu=:vid");
    $Q->execute(['vid'=>$sobre]);
    $d=$Q->fetch(PDO::FETCH_BOTH);

    $id  = $d['id_anoletivu'];
    $nrn = $d['nrn_anoletivu'];
    $obs = $d['obs_anoletivu'];

    $asaun="renova";
}
?>
<input type="hidden" name="sobre" value="<?=$asaun;?>">
<input type="hidden" name="id" value="<?=$id;?>">

<div class="col-md-12">
    <div class="form-group">
        <label>ID Ano-Letivu</label>
        <input type="text" name="txtId" class="form-control" maxlength="4" required value="<?=$id;?>" placeholder="Hatama ID">
    </div>
    <div class="form-group mt-3">
        <label>Naran Ano-Letivu</label>
        <input type="text" name="txtNaran" class="form-control" required value="<?=$nrn;?>" placeholder="Naran Ano-Letivu">
    </div>
    <div class="form-group mt-3">
        <label>Observasaun</label>
        <textarea name="txtObs" class="form-control"><?=$obs;?></textarea>
    </div>
</div>
