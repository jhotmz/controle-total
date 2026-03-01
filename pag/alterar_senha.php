<?php
session_start();
$id_usuario = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar senha</title>
    <link rel="stylesheet" href="../css/alterar_senha.css">
    <link rel="icon" href="../img/icon.png" type="image/png">
</head>
<body>
<div class="card">
    <a href="perfil.php" class="voltar">← Voltar</a>
    <h2>Alterar Senha</h2>

    <form action="../php/alterar_senha.php" method="POST">
        <input type="hidden" name="id_usuario" value="<?= $id_usuario ?>">

        <div class="form-group">
            <label>Senha atual</label>
            <div class="input-wrapper">
                <input type="password" name="senha_atual" id="senha_atual">
                <span class="toggle" onclick="toggleSenha('senha_atual', this)"><img src="../img/visibility.png"></span>
            </div>
        </div>

        <div class="form-group">
            <label>Nova senha</label>
            <div class="input-wrapper">
                <input type="password" name="nova_senha" id="nova_senha">
                <span class="toggle" onclick="toggleSenha('nova_senha', this)"><img src="../img/visibility.png"></span>
            </div>
        </div>

        <div class="form-group">
            <label>Confirmar senha</label>
            <div class="input-wrapper">
                <input type="password" name="confirmar_senha" id="confirmar_senha">
                <span class="toggle" onclick="toggleSenha('confirmar_senha', this)"><img src="../img/visibility.png"></span>
            </div>
        </div>

        <button type="submit">Alterar senha</button>
    </form>

    <?php
    if(isset($_SESSION['msg'])){
        echo "<div class='msg'>".$_SESSION['msg']."</div>";
        unset($_SESSION['msg']);
    }
    ?>
</div>

<script>
function toggleSenha(id, el){
    const input = document.getElementById(id);
    if(input.type === "password"){
        input.type = "text";
        el.innerHTML = "<img src='../img/visibility_off.png'>";
    } else {
        input.type = "password";
        el.innerHTML = "<img src='../img/visibility.png'>";
    }
}
</script>

</body>
</html>