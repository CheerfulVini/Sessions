<?php

require_once("../model/Banda.php");
session_start();
if(!$_SESSION['bandas']){
    $_SESSION['erro'] = "Não há nenhum Session para excluir";
}else{
    session_destroy();
}


header("Location: ../index.php");