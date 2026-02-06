<?php
	include '../../config/database.php';
	$sobre = $_REQUEST['sobre'];

	if($sobre=="foun"){
		$id   = "";
		$nrn  = "";
		$inc  = "";
		$fak  = "";
		$obs  = "";
		$asaun = "foun";
	}else{
		$Q = $con->prepare("SELECT * FROM t_departamentu 
			WHERE id_departamentu = :vid");
		$Q->execute(array('vid'=>$sobre));
		$d = $Q->fetch(PDO::FETCH_BOTH);

		$id   = $d["id_departamentu"];
		$nrn  = $d["nrn_departamentu"];
		$inc  = $d["inc_departamentu"];
		$fak  = $d["id_fakuldade"];
		$obs  = $d["obs_departamentu"];

		$asaun = "renova";
	}
?>

<input type="hidden" name="sobre" value="<?=$asaun;?>">
<input type="hidden" name="id" value="<?=$id;?>">

<div class="col-md-12">

	<div class="form-group">
		<label class="form-label">ID Departamentu</label>
		<input type="text" name="txtId" class="form-control" required
		minlength="2" maxlength="2"
		value="<?=$id;?>" placeholder="Hatama ID..">
	</div>

	<div class="form-group mt-3">
		<label class="form-label">Naran Departamentu</label>
		<input type="text" name="txtNaran" class="form-control" required
		value="<?=$nrn;?>" placeholder="Departamentu...">
	</div>

	<div class="form-group mt-3">
		<label class="form-label">Inicial Departamentu</label>
		<input type="text" name="txtInc" class="form-control" required
		value="<?=$inc;?>" placeholder="Inicial...">
	</div>

	<div class="form-group mt-3">
		<label class="form-label">Fakuldade</label>
		<select name="txtFakuldade" class="form-select" required>
			<option value="">-- Hili Fakuldade --</option>
			<?php
				$F = $con->query("SELECT * FROM t_fakuldade ORDER BY nrn_fakuldade");
				while($fkd = $F->fetch(PDO::FETCH_ASSOC)){
					$sel = ($fkd['id_fakuldade']==$f) ? "selected" : "";
					echo "<option value='{$fkd['id_fakuldade']}' $sel>
						{$fkd['nrn_fakuldade']}
					</option>";
				}
			?>
		</select>
	</div>

	<div class="form-group mt-3">
		<label class="form-label">Observasaun</label>
		<textarea name="txtObs" class="form-control"
		placeholder="Observasaun..."><?=$obs;?></textarea>
	</div>

</div>
