<?php
include '../../config/database.php';

if(isset($_REQUEST['sobre'])){
    $sobre = $_REQUEST['sobre'];

    $id = $_POST['txtId'];
    $nrn = $_POST['txtNaran'];
    $sexo = $_POST['txtSexo'];
    $fatin = $_POST['txtFatin'];
    $data = $_POST['txtData'];
    $ano = $_POST['txtAno'];
    $depart = $_POST['txtDepart'];
    $nivel = $_POST['txtNivel'];
    $obs = $_POST['txtObs'];

    // folder upload
    $foto_path = "";

    if(isset($_FILES['txtFoto']) && $_FILES['txtFoto']['error'] == 0){
        $ext = pathinfo($_FILES['txtFoto']['name'], PATHINFO_EXTENSION);
        $foto_path = "uploads/alumni_" . time() . "." . $ext;
        move_uploaded_file($_FILES['txtFoto']['tmp_name'], "../../".$foto_path);
    }

    if($sobre == "foun"){
        $Q = $con->prepare("INSERT INTO t_alumni SET 
            id_alumni=:vid,
            nrn_alumni=:vnrn,
            sexo=:vsexo,
            fatin_moris=:vfatin,
            data_moris=:vdata,
            id_anoletivu=:vano,
            id_departamentu=:vdepart,
            id_niveles=:vnivel,
            foto_alumni=:vfoto,
            obs_alumni=:vobs
        ");
        try {
            $Q->execute([
                'vid'=>$id, 'vnrn'=>$nrn, 'vsexo'=>$sexo, 'vfatin'=>$fatin,
                'vdata'=>$data, 'vano'=>$ano, 'vdepart'=>$depart, 'vnivel'=>$nivel,
                'vfoto'=>$foto_path, 'vobs'=>$obs
            ]);
            echo 1;
        } catch(PDOException $e){
            echo "Error simpan: ".$e->getMessage();
        }
    }

    if($sobre == "renova"){
        $Q = $con->prepare("UPDATE t_alumni SET 
            id_alumni=:vid,
            nrn_alumni=:vnrn,
            sexo=:vsexo,
            fatin_moris=:vfatin,
            data_moris=:vdata,
            id_anoletivu=:vano,
            id_departamentu=:vdepart,
            id_niveles=:vnivel,
            obs_alumni=:vobs
            ".($foto_path? ", foto_alumni=:vfoto":"")."
            WHERE id_alumni=:idUp
        ");

        $params = [
            'vid'=>$id, 'vnrn'=>$nrn, 'vsexo'=>$sexo, 'vfatin'=>$fatin,
            'vdata'=>$data, 'vano'=>$ano, 'vdepart'=>$depart, 'vnivel'=>$nivel,
            'vobs'=>$obs, 'idUp'=>$_REQUEST['id']
        ];
        if($foto_path) $params['vfoto'] = $foto_path;

        try {
            $Q->execute($params);
            echo 1;
        } catch(PDOException $e){
            echo "Error update: ".$e->getMessage();
        }
    }

    if($sobre == "apaga"){
        try {
            $Q = $con->prepare("DELETE FROM t_alumni WHERE id_alumni=:vid");
            $Q->execute(['vid'=>$_REQUEST['id']]);
            $data = ['icon'=>'success','text'=>'Apaga dadus susesu'];
        } catch(PDOException $e){
            $data = ['icon'=>'error','text'=>'Error apaga dadus'];
        }
        echo json_encode($data);
    }
}
