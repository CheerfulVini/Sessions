<?php

require_once("../model/Banda.php");
session_start();

$banda = "";

if(isset($_SESSION['bandas'])){
    if($_GET['nome'] != ""){
        $nome = $_GET['nome'];
        $criacao = $_GET['criacao'];
        $frontman = $_GET['frontman'];
        $banda = new Banda($nome, $criacao, $frontman);
        $_SESSION['erro'] = "";
        array_push($_SESSION['bandas'], $banda);
    }else{
        $_SESSION['erro'] = "Insira os dados restantes";
    }
}else{
    $_SESSION['erro'] = "Não é possível inserir sem criar um Session";
}



header("Location: ../index.php");