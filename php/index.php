<?php

require __DIR__ . '/../vendor/autoload.php';
use App\Login;
use App\Conexao;
session_start();

$login = new Login();

$login->verificarLogin($_POST['nome'],$_POST['senha']);
$_SESSION['usuario'] = $_POST['nome'];