<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    Header("Location: ../index.php");
    exit;
}
require_once('../script/conecta.php');


//Instanciar banco de dados
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

//Variáveis
$nome_item = trim($_POST['item_orcamento']);
$valor_item = trim($_POST['valor_item']);
$link_item = trim($_POST['link_item']);
$id_usuario = trim($_POST['id_usuario'] ?? '');
$id_orcamento = filter_input(INPUT_POST, 'id_orcamento', FILTER_VALIDATE_INT);
$status_item = "pendente";

//Array que acuma erros
$erros = [];

if(!filter_var($id_usuario, FILTER_VALIDATE_INT)){
    $erros[] = "ID inválido!";
}

if (empty($nome_item)) {
    $erros[] = "O nome item é obrigatório.";
}


if (empty($valor_item)) {
    $erros[] = "O nome item é obrigatório.";
} else if (!filter_var($valor_item, FILTER_VALIDATE_INT)) {
    $erros[] = "Insira um valor válido.";
}

if (!empty($link_item) && !filter_var($link_item, FILTER_VALIDATE_URL)) {
    $erros[] = "URL inválida!";
}

//Caso tenha erros, exibe e retorna na pagina despesa
if (!empty($erros)) {
    $_SESSION['msg'] = "<p style='color:red;'>" . implode("<br>", $erros) . "</p>";
    header("Location: ../pag/exibir_orcamento.php?id=$id_orcamento");
    exit;
}

//Adicionar itens no orçamento
$sql = $pdo->prepare("INSERT INTO itens_orcamentos (nome_item, valor_item, id_orcamento, link_item, status_item, id_usuario) VALUES(:nome_item, :valor_item, :id_orcamento, :link_item, :status_item, :id_usuario)");
$sql->bindParam(":id_usuario", $id_usuario);
$sql->bindParam(":nome_item", $nome_item);
$sql->bindParam(":valor_item", $valor_item);
$sql->bindParam(":id_orcamento", $id_orcamento);
$sql->bindParam(":link_item", $link_item);
$sql->bindParam(":status_item", $status_item);

if ($sql->execute()) {
    Header("Location: ../pag/exibir_orcamento.php?id=$id_orcamento");
}
