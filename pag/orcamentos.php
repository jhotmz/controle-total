<?php
session_start();
if(!isset($_SESSION['user_id'])){
    Header("Location: ../index.php");
    exit;
}

$id_usuario = $_SESSION['user_id'];

require_once("../script/conecta.php");
require_once("../controllers/OrcamentoController.php");

//Instanciar banco de dados
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

//instanciar orçamentos
$orcamentos = new Orcamento($pdo, $id_usuario);
$exibirOrcamentos = $orcamentos->ExibirOrcamentos();

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/orcamentos.css">
    <title>Orçamentos</title>
</head>
<body>
<div class="orcamento-wrapper">

    <header class="orcamento-header">
        <a href="home.php" class="btn-voltar">← Voltar</a>
        <h1>Meus Orçamentos</h1>
    </header>

    <!-- Criar Orçamento -->
    <div class="card-criar">
        <form action="../php/adicionar_orcamento.php" method="POST">
            <input type="text"
                name="nome_orcamento"
                placeholder="Nome do orçamento"
                required>
            <button type="submit">Criar</button>
        </form>
    </div>

    <?php if (!empty($_SESSION['msg'])) { ?>
        <p class="msg-feedback"><?= $_SESSION['msg'] ?></p>
        <?php unset($_SESSION['msg']); ?>
    <?php } ?>

    <?php if (!empty($exibirOrcamentos)) { ?>

        <div class="lista-orcamentos">

        <?php foreach ($exibirOrcamentos as $exibir) { ?>

            <div class="card-orcamento">

                <a href="exibir_orcamento.php?id=<?= $exibir['id'] ?>" class="orcamento-nome">
                    <?= $exibir['nome'] ?>
                </a>

                <form action="../php/excluir_orcamento.php" method="POST">
                    <input type="hidden" name="id_orcamento" value="<?= $exibir['id'] ?>">
                    <button type="submit"
                        class="btn-excluir"
                        onclick="return confirm('Tem certeza que deseja excluir este orçamento?');">
             <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg>

                    </button>
                </form>

            </div>

        <?php } ?>

        </div>

    <?php } ?>

</div>
</body>
</html>