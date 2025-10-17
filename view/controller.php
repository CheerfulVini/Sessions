<?php

require_once("../model/Banda.php");

if(!isset($_POST['op'])){
    session_start();
    $_SESSION['erro'] = "O Controller foi acessado de maneira errada.";
    header("Location: ../index.php");
}

$opcao = $_POST['op'];
$nome = $_POST['nome'];
$criacao = $_POST['criacao'];
$frontman = $_POST['frontman'];

switch ($opcao) {
    case 1:
        header("Location: criar.php?nome={$nome}&criacao={$criacao}&frontman={$frontman}");
    break;

    case 2:
        header("Location: inserir.php?nome={$nome}&criacao={$criacao}&frontman={$frontman}");
    break;

    case 3:
        header("Location: excluir.php");
    break;
    
}
