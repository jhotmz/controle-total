<?php
if($_SERVER['REQUEST_METHOD'] === "POST"){
    session_start();
    require_once("../script/conecta.php");
    
    //Instanciar banco de dados
    $Dbh = new Dbh();
    $pdo = $Dbh->getPdo();
    
    $nome_orcamento = trim($_POST['nome_orcamento'] ?? ''); 

    //Verificar se o usuário preencheu o campo orçamento
    if(empty($nome_orcamento)){
        $_SESSION['msg'] = "<p style=color:red;>Preencha o campo nome!</p>";
        header("Location: ../pag/orcamentos.php");
        exit;
    }

    //Variaveis do formulario
    $id_usuario = $_SESSION['user_id'];

    //Adicionar orçamento
    $sql = $pdo->prepare("INSERT INTO orcamento (nome, id_usuario) VALUES(:nome_orcamento, :id_usuario)");
    $sql->bindParam(":nome_orcamento", $nome_orcamento);
    $sql->bindParam(":id_usuario", $id_usuario);

    if($sql->execute()){
    //Redirecionar para a página de orçamentos
    header("Location: ../pag/orcamentos.php");
    }
 

}