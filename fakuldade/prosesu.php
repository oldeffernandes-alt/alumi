<?php 
If(isset($_REQUEST['sobre'])){
	include '../../config/database.php';

	if($_REQUEST['sobre']=='foun'){
		$id 	= $_POST['txtId'];
		$nrn 	= $_POST['txtNaran'];
		$inc 	= $_POST['txtInc'];
		$obs 	= $_POST['txtObs'];

		$Q= $con->prepare("INSERT INTO t_fakuldade SET 
			id_fakuldade= :vid, 
			nrn_fakuldade= :vnrn, 
			inc_fakuldade= :vinc, 
			obs_fakuldade= :vobs 
			");

		try{
			$Q->execute(array('vid'=>$id, 'vnrn'=>$nrn, 'vinc'=>$inc, 'vobs'=>$obs));
			echo 1;
		}catch(PDOException $e){
			echo "Rai dadus Error ".$e->getMessage();
		}

	}

	if($_REQUEST['sobre']=='renova'){
		$id 	= $_POST['txtId'];
		$nrn 	= $_POST['txtNaran'];
		$inc 	= $_POST['txtInc'];
		$obs 	= $_POST['txtObs'];

		$Q= $con->prepare("UPDATE t_fakuldade SET 
			id_fakuldade= :vid, 
			nrn_fakuldade= :vnrn, 
			inc_fakuldade= :vinc, 
			obs_fakuldade= :vobs 
			WHERE id_fakuldade= :idUp");

		try{
			$Q->execute(array('vid'=>$id, 'vnrn'=>$nrn, 'vinc'=>$inc, 
				'vobs'=>$obs, 'idUp'=>$_REQUEST['id']));
			echo 1;
		}catch(PDOException $e){
			echo "Rai dadus Error ".$e->getMessage();
		}

	}

	if($_REQUEST['sobre']=='apaga'){
		try{
			$Q = $con->prepare("DELETE FROM t_fakuldade 
				WHERE id_fakuldade= :vid");
			$Q->execute(array('vid'=>$_REQUEST['id']));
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