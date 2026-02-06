<?php 
include '../../config/database.php';
$sobre = $_REQUEST['sobre'];

if($sobre == "foun"){
    $id = $nrn = $sexo = $fatin = $data = $ano = $depart = $nivel = $foto = $obs = "";
    $asaun = "foun";
} else {
    $Q = $con->prepare("SELECT * FROM t_alumni WHERE id_alumni = :vid");
    $Q->execute(['vid'=>$sobre]);
    $d = $Q->fetch(PDO::FETCH_BOTH);

    $id = $d["id_alumni"];
    $nrn = $d["nrn_alumni"];
    $sexo = $d["sexo"];
    $fatin = $d["fatin_moris"];
    $data = $d["data_moris"];
    $ano = $d["id_anoletivu"];
    $depart = $d["id_departamentu"];
    $nivel = $d["id_niveles"];
    $foto = $d["foto_alumni"];
    $obs = $d["obs_alumni"];

    $asaun = "renova";
}
?>

<form id="formData" enctype="multipart/form-data">
<input type="hidden" name="sobre" value="<?=$asaun;?>">
<input type="hidden" name="id" value="<?=$id;?>">

<div class="col-md-12">
    <div class="form-group">
        <label>Id Alumni</label>
        <input type="text" name="txtId" class="form-control" value="<?=$id;?>" maxlength="10" required>
    </div>

    <div class="form-group mt-3">
        <label>NRN Alumni</label>
        <input type="text" name="txtNaran" class="form-control" value="<?=$nrn;?>" required>
    </div>

    <div class="form-group mt-3">
        <label>Sexo</label>
        <select name="txtSexo" class="form-select" required>
            <option value="">-- Hili Sexo --</option>
            <option value="Mane" <?=$sexo=="Mane"?"selected":""?>>Mane</option>
            <option value="Feto" <?=$sexo=="Feto"?"selected":""?>>Feto</option>
        </select>
    </div>

    <div class="form-group mt-3">
        <label>Fatin Moris</label>
        <input type="text" name="txtFatin" class="form-control" value="<?=$fatin;?>" required>
    </div>

    <div class="form-group mt-3">
        <label>Data Moris</label>
        <input type="date" name="txtData" class="form-control" value="<?=$data;?>" required>
    </div>

    <div class="form-group mt-3">
        <label>Ano Letivu</label>
        <select name="txtAno" class="form-select" required>
            <option value="">-- Hili Ano --</option>
            <?php
            $Q = $con->query("SELECT * FROM t_anoletivu ORDER BY id_anoletivu DESC");
            while($a = $Q->fetch(PDO::FETCH_LAZY)){
                $sel = $a->id_anoletivu == $ano ? "selected" : "";
                echo "<option value='{$a->id_anoletivu}' $sel>{$a->nrn_anoletivu}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group mt-3">
        <label>Departamentu</label>
        <select name="txtDepart" class="form-select" required>
            <option value="">-- Hili Departamentu --</option>
            <?php
            $Q = $con->query("SELECT * FROM t_departamentu ORDER BY nrn_departamentu");
            while($dpt = $Q->fetch(PDO::FETCH_LAZY)){
                $sel = $dpt->id_departamentu == $depart ? "selected" : "";
                echo "<option value='{$dpt->id_departamentu}' $sel>{$dpt->nrn_departamentu}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group mt-3">
        <label>Niveles</label>
        <select name="txtNivel" class="form-select" required>
            <option value="">-- Hili Niveles --</option>
            <?php
            $Q = $con->query("SELECT * FROM t_niveles ORDER BY nrn_niveles");
            while($nv = $Q->fetch(PDO::FETCH_LAZY)){
                $sel = $nv->id_niveles == $nivel ? "selected" : "";
                echo "<option value='{$nv->id_niveles}' $sel>{$nv->nrn_niveles}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group mt-3">
        <label>Foto Alumni</label>
        <input type="file" name="txtFoto" class="form-control">
        <?php if($foto): ?>
            <img src="../../<?=$foto;?>" width="100" class="mt-2">
        <?php endif; ?>
    </div>

    <div class="form-group mt-3">
        <label>Observasaun</label>
        <textarea name="txtObs" class="form-control"><?=$obs;?></textarea>
    </div>
</div>
</form>
