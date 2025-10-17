<?php
require_once("model/Banda.php");
    $msgErro = "";
    $bandas = "";
    session_start();
    if(isset($_SESSION['erro'])){
        $msgErro = $_SESSION['erro'];
    }

    if(isset($_SESSION['bandas'])){
        $bandas = $_SESSION['bandas'];
    }

    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Document</title>
</head>
<body>
    <header>
        <h1>Teste de Session</h1>
    </header>

    <main>
        <div id="conteudo">
            <?php if($msgErro){ ?>
                <div id="erro">
                    <?php print($msgErro); ?>
                </div>
            <?php } ?>

            <form action="view/controller.php" method="post">
                <input type="hidden" name="op" id="op">
                <div id="botoes">
                    <button id="criar" onclick="mudaOp(1)">Criar Session</button>
                    <button id="adicionar" onclick="mudaOp(2)">Adicionar Banda</button>
                    <button id="excluir" onclick="mudaOp(3)">Excluir Sessão</button>
                </div>

                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome">
                <label for="criacao">Data de Criação</label>
                <input type="text" name="criacao" id="criacao">
                <label for="frontman">Frontman</label>
                <input type="text" name="frontman" id="frontman">
            </form>

            <div>
                <p>itens: </p>
                <table>
                    <tr>
                        <th>Nome</th>
                        <th>Data de Criação</th>
                        <th>Frontman</th>
                    </tr>
                    <?php
                        if($bandas != ""){
                            foreach ($bandas as $banda) {
                                print("<tr>");
                                    print("<th>{$banda->getNome()}</th>");
                                    print("<th>{$banda->getCriacao()}</th>");
                                    print("<th>{$banda->getFrontman()}</th>");
                                print("</tr>");
                            }
                        }
                        
                    ?>

                </table>
            </div>
        </div>
    </main>
</body>
</html>

<script>
    function mudaOp(op){
        opcao = document.getElementById('op')
        opcao.value = op
    }
</script>