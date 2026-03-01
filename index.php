<?php
session_start();

//Se o usuário estiver logado, redirecionar para a página home
if (isset($_SESSION['user_id'])) {
    Header("Location: pag/home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/logar.css">
    <link rel="icon" href="img/icon.png" type="image/png">
    <title>Logar</title>
</head>
<body>

    <div class="card">
        <h1>Entrar</h1>

        <form action="php/logar.php" method="POST">
            <div class="field">
                <label for="usuario">Usuário</label>
                <input type="email" name="email_usuario" id="email_usuario">
            </div>

            <div class="field">
                <label for="senha">Senha</label>

                <div class="input-wrapper">
                    <input type="password" name="senha" id="senha">
                    <button type="button" id="toggleSenha"><img src="img/visibility.png"></button>
                </div>
            </div>

            <button id="enviar-form" type="submit">Entrar</button>
        </form>

        <div class="footer">
            <p>Não tem login?
                <a href="pag/cadastro.php">Cadastre-se já</a>
            </p>
            <?php if (!empty($_SESSION['msg'])) { ?>
                <p class="msg-erro"><?= $_SESSION['msg'] ?></p>
                <?php unset($_SESSION['msg']); ?>
            <?php } ?>

        </div>
    </div>
<script>
const senha = document.getElementById("senha");
const toggle = document.getElementById("toggleSenha");

toggle.addEventListener("click", () => {
    if (senha.type === "password") {
        senha.type = "text";
        toggle.innerHTML = "<img src='img/visibility_off.png'>";
    } else {
        senha.type = "password";
        toggle.innerHTML = "<img src='img/visibility.png'>";
    }
});
</script>

</body>
</html>