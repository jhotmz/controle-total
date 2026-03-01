<?php
// processa_cadastro.php

// Inicia a sessão logo no início
session_start();

// Só processa se for POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

require_once "../script/conecta.php";

try {
    $Dbh = new Dbh();
    $pdo = $Dbh->getPdo();

    // Gera novo token para próxima requisição
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    // 2. Recebe e limpa os dados
    $nome_usuario    = trim($_POST['nome_usuario'] ?? '');
    $email_usuario   = trim($_POST['email_usuario'] ?? '');
    $senha_usuario   = $_POST['senha_usuario'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';

    // 3. Validações básicas
    $erros = [];

    if (empty($nome_usuario)) {
        $erros[] = "O nome é obrigatório.";
    }

    if (empty($email_usuario)) {
        $erros[] = "O e-mail é obrigatório.";
    } elseif (!filter_var($email_usuario, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "E-mail inválido.";
    }

    if (empty($senha_usuario)) {
        $erros[] = "A senha é obrigatória.";
    } elseif (strlen($senha_usuario) < 8) {
        $erros[] = "A senha deve ter pelo menos 8 caracteres.";
    }

    if ($senha_usuario !== $confirmar_senha) {
        $erros[] = "As senhas não coincidem.";
    }

    if (!empty($erros)) {
        $_SESSION['msg'] = "<p style='color:red;'>" . implode("<br>", $erros) . "</p>";
        header("Location: ../pag/cadastro.php");
        exit;
    }

    // 4. Verifica se o e-mail já existe
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuario WHERE email = :email");
    $stmt->execute([':email' => $email_usuario]);
    
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['msg'] = "<p style='color:red;'>Este e-mail já está cadastrado.</p>";
        header("Location: ../pag/cadastro.php");
        exit;
    }

    // 5. Hash da senha (muito importante!)
    $senha_hash = password_hash($senha_usuario, PASSWORD_DEFAULT);

    // 6. Insere no banco
    $stmt = $pdo->prepare("
        INSERT INTO usuario (nome, email, senha)
        VALUES (:nome, :email, :senha)
    ");

    $stmt->execute([
        ':nome'  => $nome_usuario,
        ':email' => $email_usuario,
        ':senha' => $senha_hash
    ]);

    // 7. Login automático após cadastro
    $user_id = $pdo->lastInsertId();
    $_SESSION['user_id'] = $user_id;

    // Opcional: armazenar mais informações na sessão
    // $_SESSION['user_nome'] = $nome_usuario;
    // $_SESSION['user_email'] = $email_usuario;

    // Redireciona para home
    header("Location: ../pag/home.php");
    exit;

} catch (PDOException $e) {
    // Em produção: logar o erro e mostrar mensagem genérica
    error_log("Erro no cadastro: " . $e->getMessage());
    $_SESSION['msg'] = "<p style='color:red;'>Ocorreu um erro no sistema. Tente novamente mais tarde.</p>";
    header("Location: ../pag/cadastro.php");
    exit;
} catch (Exception $e) {
    $_SESSION['msg'] = "<p style='color:red;'>Erro inesperado: " . htmlspecialchars($e->getMessage()) . "</p>";
    header("Location: ../pag/cadastro.php");
    exit;
}