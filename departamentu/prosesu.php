<?php 
if(isset($_REQUEST['sobre'])){
	include '../../config/database.php';

	/* =========================
	   TAMBAH DATA (FOUN)
	========================= */
	if($_REQUEST['sobre']=='foun'){
		$id  = $_POST['txtId'];
		$nrn = $_POST['txtNaran'];
		$inc = $_POST['txtInc'];
		$fak = $_POST['txtFakuldade'];
		$obs = $_POST['txtObs'];

		$Q = $con->prepare("INSERT INTO t_departamentu SET 
			id_departamentu = :vid,
			nrn_departamentu = :vnrn,
			inc_departamentu = :vinc,
			id_fakuldade = :vfak,
			obs_departamentu = :vobs
		");

		try{
			$Q->execute([
				'vid'  => $id,
				'vnrn' => $nrn,
				'vinc' => $inc,
				'vfak' => $fak,
				'vobs' => $obs
			]);
			echo 1;
		}catch(PDOException $e){
			echo "Rai dadus Error ".$e->getMessage();
		}
	}

	/* =========================
	   UPDATE DATA (RENOVA)
	========================= */
	if($_REQUEST['sobre']=='renova'){
		$id  = $_POST['txtId'];
		$nrn = $_POST['txtNaran'];
		$inc = $_POST['txtInc'];
		$fak = $_POST['txtFakuldade'];
		$obs = $_POST['txtObs'];

		$Q = $con->prepare("UPDATE t_departamentu SET 
			id_departamentu = :vid,
			nrn_departamentu = :vnrn,
			inc_departamentu = :vinc,
			id_fakuldade = :vfak,
			obs_departamentu = :vobs
			WHERE id_departamentu = :idUp
		");

		try{
			$Q->execute([
				'vid'  => $id,
				'vnrn' => $nrn,
				'vinc' => $inc,
				'vfak' => $fak,
				'vobs' => $obs,
				'idUp' => $_REQUEST['id']
			]);
			echo 1;
		}catch(PDOException $e){
			echo "Rai dadus Error ".$e->getMessage();
		}
	}

	/* =========================
	   DELETE DATA (APAGA)
	========================= */
	if($_REQUEST['sobre']=='apaga'){
		try{
			$Q = $con->prepare("DELETE FROM t_departamentu 
				WHERE id_departamentu = :vid");
			$Q->execute([
				'vid' => $_REQUEST['id']
			]);

			$data = [
				'icon' => 'success',
				'text' => 'Apaga dadus susesu'
			];
		}catch(PDOException $e){
			$data = [
				'icon' => 'error',
				'text' => 'Error apaga dadus'
			];
		}
		echo json_encode($data);
	}
}
?>
