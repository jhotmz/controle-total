<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$id_usuario = $_SESSION['user_id'];
$id_despesa = filter_input(INPUT_GET, 'id_despesa', FILTER_VALIDATE_INT);
$ano = filter_input(INPUT_GET, 'ano', FILTER_VALIDATE_INT);
$mes = filter_input(INPUT_GET, 'mes', FILTER_VALIDATE_INT);


//controllers
require_once('../controllers/DespesaController.php');
require_once('../script/conecta.php');
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

//Instanciar despesa
$despesa = new DespesaController($pdo, $id_usuario);
//Função que exibe valores da despesa
$exibir_despesa = $despesa->exibirDespesa($id_despesa);
//Listar categorias
$categoria = $despesa->categoriaTransacao();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar despesa</title>
    <link rel="stylesheet" href="../css/editar-despesa.css">
</head>

<body>
<div class="page-wrapper">

    <header class="top-bar">
        <a href="home.php?mes=<?= $mes ?>&ano=<?= $ano ?>" class="btn-voltar">
            ← Voltar
        </a>
        <h1>Editar Despesa</h1>
    </header>

    <main class="content">

        <div class="form-container">
            <form action="../php/editar_despesa.php" method="POST">

                <input type="hidden" name="id_usuario" value="<?= $id_usuario ?>">
                <input type="hidden" name="id_despesa" value="<?= $exibir_despesa['id'] ?>">

                <label>Descrição</label>
                <input type="text" name="descricao_despesa"
                    value="<?= $exibir_despesa['descricao'] ?? '' ?>">

                <label>Valor</label>
                <input type="text" name="valor_despesa"
                    id="valor_despesa"
                    value="<?= $exibir_despesa['valor'] ?>">

                <label>Data</label>
                <input type="date" name="data_despesa"
                    value="<?= $exibir_despesa['data_despesa'] ?>">

                <label>Tipo</label>
                <select name="tipo_despesa">
                    <option value="entrada" <?= $exibir_despesa['tipo'] == "entrada" ? "selected" : "" ?>>Entrada</option>
                    <option value="saida" <?= $exibir_despesa['tipo'] == "saida" ? "selected" : "" ?>>Saída</option>
                </select>

                <label>Categoria</label>
                <select name="categoria_despesa">
                    <?php foreach ($categoria as $c) { ?>
                        <option value="<?= $c['id'] ?>"
                            <?= $c['id'] == $exibir_despesa['id_categoria'] ? "selected" : "" ?>>
                            <?= $c['nome'] ?>
                        </option>
                    <?php } ?>
                </select>

                <button type="submit">Salvar Alterações</button>

            </form>

            <div class="msg-erro">
                <?php
                if (isset($_SESSION['msg'])) {
                    echo $_SESSION['msg'];
                    unset($_SESSION['msg']);
                }
                ?>
            </div>

        </div>

    </main>

</div>
<script>
    const input = document.getElementById('valor_despesa');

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