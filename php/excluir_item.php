<?php
require_once("../script/conecta.php");
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

$id_item = filter_input(INPUT_POST, 'id_item', FILTER_VALIDATE_INT);
$id_orcamento = filter_input(INPUT_POST, 'id_orcamento', FILTER_VALIDATE_INT);
$id_usuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);

if (!$id_item) {
    header("Location: ../index.php");
    exit;
}

$sql = $pdo->prepare("DELETE FROM itens_orcamentos WHERE id = :id_item AND id_usuario = :id_usuario");
$sql->bindValue(":id_item", $id_item);
$sql->bindValue(":id_usuario", $id_usuario);
$sql->execute();

header("Location: ../pag/exibir_orcamento.php?id=$id_orcamento");

