<?php
include '../../config/database.php';

if(isset($_REQUEST['sobre'])){
    $sobre = $_REQUEST['sobre'];
    $id = $_POST['txtId'] ?? '';
    $nrn = $_POST['txtNaran'] ?? '';
    $obs = $_POST['txtObs'] ?? '';

    if($sobre=='foun'){
        $Q = $con->prepare("INSERT INTO t_anoletivu SET id_anoletivu=:vid, nrn_anoletivu=:vnrn, obs_anoletivu=:vobs");
        try{$Q->execute(['vid'=>$id,'vnrn'=>$nrn,'vobs'=>$obs]); echo 1;}catch(PDOException $e){echo $e->getMessage();}
    }

    if($sobre=='renova'){
        $Q = $con->prepare("UPDATE t_anoletivu SET id_anoletivu=:vid, nrn_anoletivu=:vnrn, obs_anoletivu=:vobs WHERE id_anoletivu=:idUp");
        try{$Q->execute(['vid'=>$id,'vnrn'=>$nrn,'vobs'=>$obs,'idUp'=>$_REQUEST['id']]); echo 1;}catch(PDOException $e){echo $e->getMessage();}
    }

    if($sobre=='apaga'){
        try{
            $Q=$con->prepare("DELETE FROM t_anoletivu WHERE id_anoletivu=:vid");
            $Q->execute(['vid'=>$_REQUEST['id']]);
            echo json_encode(['icon'=>'success','text'=>'Apaga susesu']);
        }catch(PDOException $e){
            echo json_encode(['icon'=>'error','text'=>'Erro apaga dadus']);
        }
    }
}
?>
