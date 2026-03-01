<?php
if($_SERVER['REQUEST_METHOD'] !== "POST"){
    Header("location: ../index.php");
    exit;
}

session_start();

require_once("../script/conecta.php");
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

$senha_atual = trim($_POST['senha_atual'] ?? '');
$nova_senha = trim($_POST['nova_senha'] ?? '');
$confirmar_senha = trim($_POST['confirmar_senha'] ?? '');
$id_usuario = trim($_POST['id_usuario'] ?? '');

$erros = [];

if(empty($senha_atual)){
    $erros[] = "Preencha a sua senha atual!";
}

if(empty($nova_senha)){
    $erros[] = "Preencha a nova senha!";
}elseif (strlen($nova_senha) < 8) {
        $erros[] = "A senha deve ter pelo menos 8 caracteres.";
    }

if(empty($confirmar_senha)){
    $erros[] = "Confirme a nova senha!";
}

if($nova_senha != $confirmar_senha){
    $erros[] = "As senhas não coincidem!";
}

if($id_usuario != $_SESSION['user_id']){
    $erros[] = "ID Usuário inválido!";
}

if(!filter_var($id_usuario, FILTER_VALIDATE_INT)){
    $erros[] = "ID Usuário inválido!";
}

//Caso tenha erros, exibe e retorna na pagina despesa
if (!empty($erros)) {
    $_SESSION['msg'] = "<p style='color:red;'>" . implode("<br>", $erros) . "</p>";
    header("Location: ../pag/alterar_senha.php");
    exit;
}

//Conferir se senha digitada é a mesma no banco de dados
$sql = $pdo->prepare("SELECT senha FROM usuario WHERE id = :id_usuario");
$sql->bindValue(":id_usuario", $id_usuario);
$sql->execute();
$user = $sql->fetch(PDO::FETCH_ASSOC);

//Verifica se senha digitada pelo usuário é a mesma no banco de dados
if (!password_verify($senha_atual, $user['senha'])) {
    $_SESSION['msg'] = "Senha não confere com a do banco de dados!";
    header("Location: ../pag/alterar_senha.php");
    exit;
}

$senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

$update = $pdo->prepare("UPDATE usuario SET senha = :senha WHERE id = :id_usuario");
$update->bindValue(":id_usuario", $id_usuario);
$update->bindValue(":senha", $senha_hash);

if($update->execute()){
$_SESSION['msg'] = "<p>Sucesso ao alterar senha!</p>";
Header("location: ../pag/alterar_senha.php");
}


