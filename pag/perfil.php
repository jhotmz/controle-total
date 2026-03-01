<?php
session_start();

if(!isset($_SESSION['user_id'])){
    Header("Location: ../index.php");
    exit;
}

$id_usuario = $_SESSION['user_id'];

require_once("../script/conecta.php");
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

$query_usuario = $pdo->prepare("SELECT id, nome, email FROM usuario WHERE id = :id_usuario");
$query_usuario->bindValue(":id_usuario", $id_usuario);
$query_usuario->execute();
$exibir_user = $query_usuario->fetch(PDO::FETCH_ASSOC);

if($query_usuario->rowCount() < 1){
    Header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfil</title>
<link rel="stylesheet" href="../css/perfil.css">
</head>

<body>

<div class="card">

    <a href="home.php" class="voltar">← Voltar</a>

    <div class="avatar">
        <?= strtoupper(substr($exibir_user['nome'],0,1)) ?>
    </div>

    <h1><?= $exibir_user['nome'] ?></h1>
    <div class="email"><?= $exibir_user['email'] ?></div>

    <div class="actions">
        <a href="alterar_senha.php" class="btn-senha">Alterar senha</a>
    </div>

</div>

</body>
</html>
