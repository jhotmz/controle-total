<?php
session_start();
$id_usuario = $_SESSION['user_id'];

require_once("../script/conecta.php");
require_once("../controllers/OrcamentoController.php");

if (!isset($_SESSION['user_id'])) {
    Header("Location: ../index.php");
    exit;
}

//Id do item pelo get
$id_orcamento = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

//Instanciar banco de dados
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();


$orcamentos = new Orcamento($pdo, $id_usuario);

$exibirOrcamentos = $orcamentos->exibirNomeOrcamento($id_orcamento);


if($exibirOrcamentos < 1){
    Header("Location: ../index.php");
    exit;
}


//Exibir itens

$exibirItem = $orcamentos->ExibirItemOrcamento($id_orcamento);

//Total pago/gasto
$somarTotalStatus = $orcamentos->SomarTotalStatus($id_orcamento);

$somarTotal= $orcamentos->SomarTotal($id_orcamento);

$totalPago     = $somarTotalStatus['pago'] ?? 0;
$totalPendente = $somarTotalStatus['pendente'] ?? 0;

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $exibirOrcamentos['nome']; ?></title>
    <link rel="stylesheet" href="../css/exibir_orcamento.css">
</head>

<body>
   <div class="orcamento-detalhe-wrapper">

    <header class="orcamento-header">
        <a href="orcamentos.php" class="btn-voltar">← Voltar</a>
        <h1>Itens do Orçamento</h1>
    </header>

    <!-- FORM ADICIONAR ITEM -->
    <div class="card-form">
        <form action="../php/adicionar_item_orcamento.php" method="POST">
            <input type="hidden" name="id_orcamento" value="<?= $id_orcamento ?>">
            <input type="hidden" name="id_usuario" value="<?= $id_usuario ?>">

            <input type="text" name="item_orcamento" placeholder="Nome do item" required>
            <input type="number" step="0.01" name="valor_item" placeholder="Valor">
            <input type="text" name="link_item" placeholder="Link do produto">

            <button type="submit">Adicionar Item</button>
        </form>
    </div>

    <?php if (!empty($_SESSION['msg'])) { ?>
        <p class="msg-feedback"><?= $_SESSION['msg'] ?></p>
        <?php unset($_SESSION['msg']); ?>
    <?php } ?>

    <!-- LISTA DE ITENS -->
    <div class="lista-itens">

        <?php foreach ($exibirItem as $exibir) {
            $statusPago = $exibir['status_item'] === 'pago';
            $textoBotao = $statusPago ? ' Pendente' : ' Marcar Pago';
        ?>

            <div class="card-item <?= $statusPago ? 'pago' : 'pendente' ?>">

                <div class="item-topo">
                    <h3><?= $exibir['nome_item'] ?></h3>
                    <span class="valor">
                        R$ <?= number_format($exibir['valor_item'], 2, ',', '.') ?>
                    </span>
                </div>

                <div class="item-info">
                    <?php if (!empty($exibir['link_item'])) { ?>
                        <a href="<?= $exibir['link_item'] ?>" target="_blank">🔗 Ver produto</a>
                    <?php } ?>
                    <span class="status"><?= ucfirst($exibir['status_item']) ?></span>
                </div>

                <div class="acoes">
                    <form action="../php/mudar_status.php" method="post">
                        <input type="hidden" name="id_item" value="<?= $exibir['id'] ?>">
                        <input type="hidden" name="id_orcamento" value="<?= $id_orcamento ?>">
                        <button type="submit" class="btn-status">
                            <?= $textoBotao ?>
                        </button>
                    </form>

                    <form action="../php/excluir_item.php" method="post">
                        <input type="hidden" name="id_item" value="<?= $exibir['id'] ?>">
                        <input type="hidden" name="id_orcamento" value="<?= $id_orcamento ?>">
                        <input type="hidden" name="id_usuario" value="<?= $id_usuario ?>">
                        <button type="submit"
                            class="btn-excluir"
                            onclick="return confirm('Excluir este item?');">
                       <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg>
                        </button>
                    </form>
                </div>

            </div>

        <?php } ?>

    </div>

    <!-- RESUMO -->
    <div class="resumo-card">
        <div>Total: <strong>R$ <?= number_format($somarTotal['total'],2,',','.') ?></strong></div>
        <div>Pendente: <strong>R$ <?= number_format($totalPendente,2,',','.') ?></strong></div>
        <div>
            Pago:
            <strong>
                <?php
                if ($totalPago == $somarTotal['total']) {
                    echo "Tudo quitado!";
                } else {
                    echo "R$ " . number_format($totalPago,2,',','.');
                }
                ?>
            </strong>
        </div>
    </div>

</div>  
</body>



</html>