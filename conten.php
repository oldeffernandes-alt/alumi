<?php
if(isset($_REQUEST['page'])){

    $page = $_REQUEST['page'];
    
    if($page == "home"){
        echo "<h1>BEMVINDO MAI HAU NIA WEBSITE</h1>";
    }

    if($page == "fakuldade"){
        echo "<h2>PAJINA FAKULDADE</h2>";
        include 'pages/fakuldade/view.php';
    }

    if($page == "departamentu"){
        echo "<h1>PAJINA DEPARTAMENTU</h1>";
        include 'pages/departamentu/view.php';
    }

    if($page == "alumni"){
        echo "<h1>PAJINA ALUMNI</h1>";
        include 'pages/alumni/view.php';
    }

    if($page == "anoletivu"){
        echo "<h1>PAJINA ANO-LETIVU</h1>";
        include 'pages/anoletivu/view.php';
    }

    if($page == "nivels"){
        echo "<h1>PAJINA NIVEL ESTUDU</h1>";
        include 'pages/niveles/view.php';
    }

}else{
    echo "<h1>BEMVINDO MAI HAU NIA PAJINA</h1>";
}
?>
