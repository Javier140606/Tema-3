<?php
require_once 'conexion.php';

$con = conectar();

if ($con === null){
    die('');
}

echo "Conectado";

$stm = $con->prepare("select * from cursos");
$stm->execute();
$stm->fetchAll();
$resultado = $stm->fetchAll();
print_r($resultado);

?>