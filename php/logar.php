<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../index.php");
    exit;
}

require_once("../script/conecta.php");

$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

if (
    empty(trim($_POST['email_usuario'])) ||
    empty(trim($_POST['senha']))
) {
    $_SESSION['msg'] = "Preencha todos os campos!";
    header("Location: ../index.php");
    exit;
}

//Dados vindos do formulário
$email = trim($_POST['email_usuario']);
$senha = trim($_POST['senha']);

// Buscar usuário
$query = $pdo->prepare("
    SELECT id, email, senha 
    FROM usuario 
    WHERE email = :email
");

$query->bindValue(":email", $email, PDO::PARAM_STR);
$query->execute();

//Verificar se email existe
if ($query->rowCount() === 0) {
    $_SESSION['msg'] = "Dados inválidos!";
    header("Location: ../index.php");
    exit;
}

$user = $query->fetch(PDO::FETCH_ASSOC);

//Verificar se a senha está correta
if (!password_verify($senha, $user['senha'])) {
    $_SESSION['msg'] = "Dados inválidos!";
    header("Location: ../index.php");
    exit;
}
session_regenerate_id(true);

//Se estiver tudo ok, logar usuário
$_SESSION['user_id'] = $user['id'];
header("Location: ../pag/home.php");
exit;
