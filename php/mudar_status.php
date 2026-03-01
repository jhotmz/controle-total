<?php



require_once("../script/conecta.php");
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

$id_item = filter_input(INPUT_POST, 'id_item', FILTER_VALIDATE_INT);
$id_orcamento = filter_input(INPUT_POST, 'id_orcamento', FILTER_VALIDATE_INT);

if (!$id_item) {
    header("Location: ../index.php");
    exit;
}

$sql = "
    UPDATE itens_orcamentos
    SET status_item = 
        CASE 
            WHEN status_item = 'pago' THEN 'pendente'
            ELSE 'pago'
        END
    WHERE id = :id_item
";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id_item', $id_item, PDO::PARAM_INT);
$stmt->execute();

header("Location: ../pag/exibir_orcamento.php?id=$id_orcamento");

