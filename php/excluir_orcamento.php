<?php
if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    Header("Location: ../index.php");
    exit;
}
session_start();
$id_usuario = $_SESSION['user_id'];
$id_orcamento = trim($_POST['id_orcamento']);

if (empty($id_orcamento)) {
    Header("Location: ../index.php");
    exit;
}else if(!filter_var($id_orcamento, FILTER_VALIDATE_INT)){
    die("ID inválido");
}

require_once("../script/conecta.php");

$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

$deletar = $pdo->prepare("DELETE FROM orcamento WHERE id = :id_orcamento AND id_usuario = :id_usuario");
$deletar->bindValue(":id_orcamento", $id_orcamento);
$deletar->bindValue(":id_usuario", $id_usuario);
$deletar->execute();

Header("Location: ../pag/orcamentos.php");

