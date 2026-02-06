<?php
include '../../config/database.php';

if(isset($_REQUEST['sobre'])){
    $sobre = $_REQUEST['sobre'];
    $id  = $_POST['txtId'] ?? '';
    $nrn = $_POST['txtNaran'] ?? '';
    $inc = $_POST['txtInc'] ?? '';
    $obs = $_POST['txtObs'] ?? '';

    if($sobre=='foun'){
        $Q = $con->prepare("INSERT INTO t_niveles SET id_niveles=:vid, nrn_niveles=:vnrn, inc_niveles=:vinc, obs_niveles=:vobs");
        try{
            $Q->execute(['vid'=>$id,'vnrn'=>$nrn,'vinc'=>$inc,'vobs'=>$obs]);
            echo 1;
        }catch(PDOException $e){ echo $e->getMessage();}
    }

    if($sobre=='renova'){
        $Q = $con->prepare("UPDATE t_niveles SET id_niveles=:vid, nrn_niveles=:vnrn, inc_niveles=:vinc, obs_niveles=:vobs WHERE id_niveles=:idUp");
        try{
            $Q->execute(['vid'=>$id,'vnrn'=>$nrn,'vinc'=>$inc,'vobs'=>$obs,'idUp'=>$_REQUEST['id']]);
            echo 1;
        }catch(PDOException $e){ echo $e->getMessage();}
    }

    if($sobre=='apaga'){
        try{
            $Q = $con->prepare("DELETE FROM t_niveles WHERE id_niveles=:vid");
            $Q->execute(['vid'=>$_REQUEST['id']]);
            echo json_encode(['icon'=>'success','text'=>'Apaga susesu']);
        }catch(PDOException $e){
            echo json_encode(['icon'=>'error','text'=>'Erro apaga dadus']);
        }
    }
}
?>
