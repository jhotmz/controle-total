<?php
session_start();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro - Controle Financeiro</title>
  <link rel="stylesheet" href="../css/cadastro.css">
      <link rel="icon" href="../img/icon.png" type="image/png">
</head>
<body>
<style>
    .msg-erro {
        color: red;
    }
</style>

  <div class="container">
    <div class="card">
      <div class="header">
        <h1>Controle total</h1>
        <p>Crie sua conta e organize sua vida financeira</p>
      </div>

      <form action="../php/cadastrar_usuario.php" method="POST">
        <div class="field">
          <label>Nome completo</label>
          <input type="text" placeholder="Seu nome" name="nome_usuario" id="nome_usuario">
        </div>

        <div class="field">
          <label>E-mail</label>
          <input type="email" placeholder="seu@email.com" name="email_usuario" id="email_usuario">
        </div>

        <div class="field">
          <label>Senha</label>
          <input type="password" placeholder="••••••••" name="senha_usuario" id="senha_usuario">
        </div>

        <div class="field">
          <label>Confirmar senha</label>
          <input type="password" placeholder="••••••••" name="confirmar_senha" id="confirmar_senha">
        </div>

        <button type="submit">Criar conta</button>
      </form>


      <div class="footer">
        <p>Já tem uma conta?
          <a href="../index.php">Entrar</a>
        </p>
        
      <?php
      if (!empty($_SESSION['msg'])) { ?>
        <p class="msg-erro"><?= $_SESSION['msg'] ?></p>
        <?php unset($_SESSION['msg']); ?>
      <?php } ?>

      </div>

    </div>
  </div>

</body>

</html>