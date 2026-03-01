<?php
include('../script/conecta.php');
require_once('../controllers/DespesaController.php');

session_start();
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

$usuario_id = $_SESSION['user_id'];

$controller = new DespesaController($pdo, $usuario_id);
$categoria = $controller->categoriaTransacao();
$voltar = $_SERVER['HTTP_REFERER'] ?? 'home.php';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Adicionar Saldo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/form-saldo.css">
</head>

<body>

    <div class="container">
        <p><a id="voltar" href="home.php">Voltar</a></p>
        <h1>Adicionar saldo</h1>

        <form action="../php/adicionar_saldo.php" method="POST" class="form-card">
            <input type="hidden" name="usuario_id" value="<?= $usuario_id ?>">

            <div class="field">
                <label>Descrição</label>
                <input type="text" name="nome_saldo" placeholder="Ex: Salário">
            </div>

            <div class="field">
                <label>Valor</label>
                <input type="text" name="valor_saldo" placeholder="R$ 0,00">
            </div>

            <div class="field">
                <label>Data</label>
                <input type="date" name="data_saldo">
            </div>

            <div class="field">
                <label>Categoria</label>
                <select name="categoria_saldo">
                    <?php foreach ($categoria as $exibirCategoria): ?>
                        <option value="<?= $exibirCategoria['id'] ?>">
                            <?= $exibirCategoria['nome'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                   
            </div>

            <button type="submit">Salvar</button>
            <div class="links">
                 <a id="linkRef" href="adicionarDespesa.php">Adicionar despesa</a>
            </div>
           
        </form>
     
        <?php
        if (!empty($_SESSION['msg'])) { ?>
            <p class="msg-erro"><?= $_SESSION['msg'] ?></p>
            <?php unset($_SESSION['msg']); ?>

        <?php
         }
        ?>
    </div>

<script>
        const input = document.getElementById('valor_saldo');

input.addEventListener('input', function(e) {
    let valor = this.value;
    
    // Remove tudo que não é dígito
    let numeros = valor.replace(/\D/g, '');
    
    // Se não tiver nada, deixa vazio ou 0,00
    if (!numeros) {
        this.value = '';
        return;
    }
    
    // Garante pelo menos 3 caracteres (para ter centavos)
    // Ex: 1 vira 001 → 0,01
    //     25 vira 025 → 0,25
    //     2578 vira 2578 → 25,78
    
    if (numeros.length <= 2) {
        this.value = '0,' + numeros.padStart(2, '0');
    } else {
        // Pega os dois últimos como centavos
        let parteInteira = numeros.slice(0, -2);
        let centavos    = numeros.slice(-2);
        
        // Monta o valor formatado sem milhar por enquanto
        this.value = parteInteira + ',' + centavos;
    }
});
input.addEventListener('blur', function() {
    if (this.value) {
        let num = this.value.replace(/\D/g, '');
        if (num) {
            let int = num.slice(0, -2) || '0';
            let dec = num.slice(-2);
            this.value = Number(int) + ',' + dec;
        }
    }
});
</script>

</body>
</html>