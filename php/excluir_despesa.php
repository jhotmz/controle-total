<?php

if($_SERVER['REQUEST_METHOD'] !== "POST"){
    Header("location: ../index.php");
    exit;
}

    require_once('../script/conecta.php');
    $Dbh = new Dbh();
    $pdo = $Dbh->getPdo();

    session_start();
    $id_despesa = filter_input(INPUT_POST, 'id_despesa',FILTER_VALIDATE_INT); 
    $id_usuario = $_SESSION['user_id'] ?? null;
    
    $mes = filter_input(INPUT_POST, 'mes', FILTER_VALIDATE_INT);
    $ano = filter_input(INPUT_POST, 'ano', FILTER_VALIDATE_INT);

    echo $id_despesa."<br>".$mes."<br>"."<br>".$ano."<br>"."$id_usuario";
    $sql = "DELETE FROM despesa WHERE id_usuario = :id_usuario AND grupo_id = :grupo_id OR id = :id_despesa";
    
    $excluir_despesa = $pdo->prepare($sql);
    $excluir_despesa->bindValue(":id_usuario", $id_usuario);
    $excluir_despesa->bindValue(":grupo_id", $id_despesa);
    $excluir_despesa->bindValue(":id_despesa", $id_despesa);


    if($excluir_despesa->execute()){
    header("Location: ../pag/home.php?mes=$mes&ano=$ano");
    }
