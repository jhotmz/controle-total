<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])){
    $_SESSION['msg'] = ['tipo' => 'error', 'texto' => 'Acesso inválido. Use o formulário.'];
    header("Location: ../pag/gerar_pdf.php");
    exit;
}

$mes        = trim($_POST['mes_pdf'] ?? '');
$ano        = trim($_POST['ano_pdf'] ?? '');
$id_usuario = trim($_POST['id_usuario'] ?? '');


if (empty($mes) || empty($ano) || !is_numeric($mes) || !is_numeric($ano)) {
    $_SESSION['msg'] = '<p style: color:red;>Mês e ano são obrigatórios e devem ser numéricos.</p>';
    header("Location: ../pag/gerar_pdf.php");
    exit;
}

//Se o ID vindo do formulário for diferente do ID da sessão, dará erro
if($id_usuario != $_SESSION['user_id']){
    $_SESSION['msg'] = 'ID Inválido!';
    header("Location: ../pag/gerar_pdf.php");
    exit;
}

$mes = (int)$mes;
$ano = (int)$ano;
$id_usuario = (int)$id_usuario;
//Verifica se mês está entre 1 a 12, ou ano inválido
if ($mes < 1 || $mes > 12 || $ano < 2020) {
    $_SESSION['msg'] = 'Mês ou ano inválido.';
    header("Location: ../pag/gerar_pdf.php");
    exit;
}

$meses = [
    1 => "Janeiro", 2 => "Fevereiro", 3 => "Março", 4 => "Abril",
    5 => "Maio", 6 => "Junho", 7 => "Julho", 8 => "Agosto",
    9 => "Setembro", 10 => "Outubro", 11 => "Novembro", 12 => "Dezembro",
];
require('../script/conecta.php');
require '../vendor/autoload.php';
require_once '../controllers/DespesaController.php';

use Dompdf\Dompdf;
use Carbon\Carbon;

Carbon::setLocale('pt_BR');

// Conexão
    $Dbh = new Dbh();
    $pdo = $Dbh->getPdo();

$controller = new DespesaController($pdo, $id_usuario);

try {
    $entradas = $controller->consultaTransacao('entrada', $mes, $ano);
    $saidas   = $controller->consultaTransacao('saida', $mes, $ano);
    $extratoMes = $controller->extratoMes($mes, $ano);
} catch (Exception $e) {
    $_SESSION['msg'] = 'Erro ao consultar os dados financeiros.';
    header("Location: ../pag/gerar_pdf.php");
    exit;
}


//Consulta de entradas
foreach ($entradas as $entradasDesp) {
    $entradasMes = $entradasDesp['total'] ?? 0;
}

//Consulta de saídas
foreach ($saidas as $saidasDesp) {
    $saidasMes = $saidasDesp['total'] ?? 0  ;
}

//Saldo atual do usuário
$saldoAtual = $entradasMes - $saidasMes ?? 0;

// Começa o HTML
ob_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; }
        h1, h2, h3 { color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .positivo { color: green; }
        .negativo { color: red; }
    </style>
</head>
<body>

<h1>Resumo Mensal - <?= $meses[$mes] ?> / <?= $ano ?></h1>

<h2>Entradas do mês</h2>
<h3>R$ <?= number_format($entradasMes, 2, ',', '.') ?></h3>

<h2>Saídas do mês</h2>
<h3>R$ <?= number_format($saidasMes, 2, ',', '.') ?></h3>

<h2>Saldo do mês</h2>
<h3 class="<?= $saldoAtual >= 0 ? 'positivo' : 'negativo' ?>">
    R$ <?= number_format($saldoAtual, 2, ',', '.') ?>
</h3>

<h1>Extrato</h1>

<table>
    <thead>
        <tr>
            <th>Data</th>
            <th>Descrição</th>
            <th>Valor</th>
            <th>Categoria</th>
            <th>Tipo</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($extratoMes as $item){  ?>
            <tr>
                <td><?= Carbon::parse($item['data_despesa'])->format('d/m/Y') ?></td>
                <td><?= htmlspecialchars($item['descricao'] ?? '-') ?></td>
                <td>R$ <?= number_format($item['valor'] ?? 0, 2, ',', '.') ?></td>
                <td><?= htmlspecialchars($item['categoria_nome'] ?? '-') ?></td>
                <td><?= htmlspecialchars($item['tipo'] ?? '-') ?></td>
            </tr>
        <?php }?>
        <?php if (empty($extratoMes)){ ?>
            <tr><td colspan="5">Nenhum lançamento encontrado neste período.</td></tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
<?php
$html = ob_get_clean();

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Envia o PDF direto (sem redirecionar depois)
$dompdf->stream("resumo_{$mes}_{$ano}.pdf", ['Attachment' => false]); // false = abre no navegador
