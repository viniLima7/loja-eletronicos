<?php

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "loja-eletronicos";

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if($conexao->connect_errno) {
    die('Erro de conexão: ' . $conexao->connect_error);
}

?>