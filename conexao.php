<?php
$host = 'localhost'; 
$usuario = 'root'; 
$senha = ''; 
$database = 'secretaria_escolar'; 

$mysqli = new mysqli($hostname, $usuario, $senha, $bancodedados);
if ($mysql->connect_errno) {
    echo "falha ao connectar:(" . $mysqli->connetc_errno . ")" . $mysqli->connect_errno;
}
else
    echo "Conectado ao Banco de Dados";
?>