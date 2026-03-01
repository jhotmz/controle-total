<?php
session_start();
if($_SERVER['REQUEST_METHOD'] !== "POST"){
    Header("Location: ../index.php");
    exit;
}
//IDs do formulário
$id_despesa = filter_input(INPUT_POST, 'id_despesa', FILTER_VALIDATE_INT);
$id_usuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);

//Banco de dados
require_once('../script/conecta.php');
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

//Formulário
$descricao = trim($_POST['descricao_despesa'] ?? '');
$tipo = trim($_POST['tipo_despesa'] ?? '');
$valor = trim($_POST['valor_despesa'] ?? '');
$categoria = trim($_POST['categoria_despesa'] ?? '');
$data = trim($_POST['data_despesa'] ?? '');
$erros = [];    
$valorAtualizado = str_replace(',', '.', $valor);

if(empty($descricao)){
    $erros[] = "A descricao é obrigatória!";
}

if(empty($tipo)){
   $erros[] = "O tipo é obrigatório!"; 
}else if($tipo !== "entrada" && $tipo !== "saida"){
    $erros[] = "Tipo de despesa inválido, preencha 'entrada' ou 'saída'.    ";
}

if(empty($valorAtualizado)){
    $erros[] = "O valor é obrigatório!";
}else if(!filter_var($valorAtualizado, FILTER_VALIDATE_FLOAT)){
    $erros[] = "Preencha apenas números!";
}

if(empty($categoria)){
    $erros[] = "A categoria é obrigatória!";
}

if(empty($data)){
    $erros[] = "A data é obrigatória!";
}

if (!empty($erros)) {
        $_SESSION['msg'] = "<p style='color:red;'>" . implode("<br>", $erros) . "</p>";
        header("Location: ../pag/editarDespesa.php?id_despesa=$id_despesa");
        exit;
 }

$update = $pdo->prepare("UPDATE despesa SET descricao = :descricao, tipo = :tipo,
 data_despesa = :data_despesa, valor = :valor_despesa, id_categoria = :id_categoria WHERE id = :id_despesa AND id_usuario = :id_usuario");

 $update->bindValue(":id_despesa", $id_despesa);
 $update->bindValue(":id_usuario", $id_usuario);
 $update->bindValue(":descricao", $descricao);
 $update->bindValue(":tipo", $tipo);
 $update->bindValue(":data_despesa", $data);
 $update->bindValue(":valor_despesa", $valorAtualizado);
 $update->bindValue(":id_categoria", $categoria);

if($update->execute()){
    $_SESSION['msg'] = "<p style=color:green;>Sucesso ao editar!</p>";
   header("Location: ../pag/editarDespesa.php?id_despesa=$id_despesa");
    exit;
}

 
