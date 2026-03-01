<?php
session_start();

// Se não estiver logado, é direcionado para página de login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
} else {
    $usuario_id = $_SESSION['user_id'];
}

//Banco de dados e controller despesas
include('../script/conecta.php');
require_once "../controllers/DespesaController.php";

//Instanciar banco de dados
$Dbh = new Dbh();
$pdo = $Dbh->getPdo();


//CARBON
require __DIR__ . '/../vendor/autoload.php';

use Carbon\Carbon;

Carbon::setLocale('pt_BR');

//Array com numero respectivo do mês
$meses = [
    "1" => "Janeiro",
    "2" => "Fevereiro",
    "3" => "Março",
    "4" => "Abril",
    "5" => "Maio",
    "6" => "Junho",
    "7" => "Julho",
    "8" => "Agosto",
    "9" => "Setembro",
    "10" => "Outubro",
    "11" => "Novembro",
    "12" => "Dezembro",
];

//Variaveis ano e mes com limitações
$ano = filter_input(INPUT_GET, 'ano', FILTER_VALIDATE_INT, ['options' => ['min_range' => 2000, 'max_range' => 2099]]);
$mes = filter_input(INPUT_GET, 'mes', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1,   'max_range' => 12]]);
$dia_inicio = filter_input(INPUT_GET, 'dia_inicio', FILTER_VALIDATE_INT);
$dia_fim = filter_input(INPUT_GET, 'dia_fim', FILTER_VALIDATE_INT);

//Garantir que sempre possua valor na URL
if (!$ano || !$mes) {
    $ano = date('Y');
    $mes = date('n');

    header("Location: home.php?mes=$mes&ano=$ano");
    exit;
}

//NAVEGAR ENTRE MESES


//Reduzir um mês
$mesPassado = $mes - 1;
$anoPassado = $ano;

//Se mes for menor que um, fica no valor 12 e ano diminui 1
if ($mesPassado < 1) {
    $mesPassado = 12;
    $anoPassado--;
}

//Próximo mês
$mesProximo = $mes + 1;
$anoProximo = $ano;

//Se mês for maior que 12, se torna um e acrescenta +1 no ano.
if ($mesProximo > 12) {
    $mesProximo = 1;
    $anoProximo++;
}

//Receitas e despesas instanciadas
$controller = new DespesaController($pdo, $usuario_id);
$entradas = $controller->consultaTransacao('entrada', $mes, $ano);
$saidas = $controller->consultaTransacao('saida', $mes, $ano);

//Dados do mês e ano
$extratoMes = $controller->extratoMes($mes, $ano);
//Dados do tipo entrada
$graficoEntradas = $controller->graficoApex($mes, $ano, 'entrada');
//Dados do tipo saida
$graficoDespesas = $controller->graficoApex($mes, $ano, 'saida');


//Consulta de entradas
foreach ($entradas as $entradasDesp) {
    $entradasMes = number_format($entradasDesp['total'], 2, ",", ".");
}

//Consulta de saídas
foreach ($saidas as $saidasDesp) {
    $saidasMes = number_format($saidasDesp['total'], 2, ",", ".");
}

//Saldo atual do usuário
$saldoAtual = $entradasDesp['total'] - $saidasDesp['total'];

//Saldo formatado no padrão brasileiro
$saldoAtual = number_format($saldoAtual, 2, ",", ".");

//LINKS DAS IMAGENS
$entrada_img = "<img src='../img/north.png'>";
$saida_img = " <img src='../img/south.png'>"
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/home.css">
    <title>Inicio</title>
    <link rel="icon" href="../img/icon.png" type="image/png">
    <script src="../apexcharts-bundle/dist/apexcharts.min.js"></script>
</head>

<body>
    <!-- BOTÃO MOBILE -->
    <button class="menu-toggle" id="menuToggle">☰</button><br><br>

    <nav class="sidebar" id="sidebar">

        <div class="logo">
            <h1>Controle Total</h1>
            <span>Dashboard</span>
        </div>

        <div class="menu-links">
            <a href="home.php">Página inicial</a>
            <a href="orcamentos.php">Orçamentos</a>
            <a href="gerar_pdf.php">Gerar PDF</a>
            <a href="perfil.php">Perfil</a>
        </div>

        <div class="menu-footer">
            <a href="../php/sair.php" class="logout"> Sair</a>
        </div>

    </nav>


    <section>

        <h2>Resumo mensal</h2>
        <div class="caixa-mes">
            <!-- mês anterior -->
            <a class="seta-esquerda" href="home.php?mes=<?= $mesPassado ?>&ano=<?= $anoPassado ?>">
                <img src="../img/arrow_back.png"> <?= substr($meses[$mesPassado], 0, 3) ?>
            </a>

            <p class="titulo-mes">Mês de <?= $meses[$_GET['mes']] ?></p>

            <!-- próximo mês -->
        <a class="seta-direita" href="home.php?mes=<?= $mesProximo ?>&ano=<?= $anoProximo ?>">
                <?= substr($meses[$mesProximo], 0, 3) ?> <img src="../img/arrow_forward.png">
            </a>
        </div>

        <!-- NAVEGAR ENTRE OS MESES -->
        <div class="navegacao-meses">


        </div>

        <!-- RESUMO DOS GASTOS -->
        <div class="info-gastos">
            <div class="saldo-atual">
                <h3>Saldo atual</h3>
                <p>R$<?= $saldoAtual ?? 0 ?></p>
            </div>
            <div class="entradas-mensais">
                <h3>Entradas do mês</h3>
                <p>R$<?= $entradasMes ?? 0 ?></p>
            </div>
            <div class="saidas-mensais">
                <h3>Saídas do mês</h3>
                <p>R$<?= $saidasMes ?? 0 ?></p>
            </div>
        </div>

        <!-- GRÁFICOS COM DESPESAS E CATEGORIA -->
        <?php
        $catDesp = [];
        $valDesp = [];

        foreach ($graficoDespesas as $d) {
            $catDesp[] = $d['categoria_nome'];
            $valDesp[] = (float)$d['total'];
        }

        $catEnt = [];
        $valEnt = [];

        foreach ($graficoEntradas as $e) {
            $catEnt[] = $e['categoria_nome'];
            $valEnt[] = (float)$e['total'];
        }
        ?>

        <!-- EXIBIR GRÁFICOS -->
        <div class="graficos">
            <h3 id="receitasTitle">Receitas</h3>
            <div id="graficoEntradas"></div>

            <h3 id="despesasTitle">Despesas</h3>
            <div id="graficoDespesas"></div>
        </div>


        <!-- ADICIONAR DESPESA/SALDO -->
        <div class="adicionar-despesa">
            <h2>Adicionar</h2>
            <a href="adicionarSaldo.php">Adicionar saldo</a>
            <a href="adicionarDespesa.php">Adicionar despesa</a>
        </div>

        <div class="resumo-mensal">
            <h2>Lançamentos futuros</h2>
            <div class="filtro-datas">
                <label for="dia_inicio">Mostrar contas entre:</label>

                <div class="select-group">
                    <select name="dia_inicio" id="dia_inicio" class="select-custom">
                        <option selected disabled value="">Início</option>
                        <?php for ($i = 1; $i <= 30; $i++) { ?>
                            <option value="<?= $i ?>"><?= $i ?></option>
                        <?php } ?>
                    </select>

                    <span class="separador">e</span>

                    <select name="dia_fim" id="dia_fim" class="select-custom">
                        <option selected disabled value="">Fim</option>
                        <?php for ($i = 1; $i <= 31; $i++) { ?>
                            <option value="<?= $i ?>"><?= $i ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

                <input type="hidden" id="mes" name="mes" value="<?= $mes ?>">
                <input type="hidden" id="ano" name="ano" value="<?= $ano ?>">
                <div class="button-busca">

                <button onclick="buscarDespesas()">Buscar</button>

                </div>

                <table id="tabela" style="display:none;">
                    <thead>
                        <tr>
                            <th>Descrição</th>
                            <th>Data</th>
                            <th>Preço</th>
                        </tr>
                    </thead>
                    <tbody id="tbody"></tbody>
                </table>

                <p id="total"></p>
                <p id="saldoDia"></p>
                <p id="saldoFinal"></p>

            </div>


    </section>

    <footer class="extrato-container">

        <?php if (!empty($extratoMes)) { ?>



            <div class="extrato-lista">
                <h2 class="titulo-detalhes">Detalhes</h2>
                <?php foreach ($extratoMes as $extrato) { ?>
                    <div class="card-extrato">

                        <div class="linha-topo">
                            <span class="data">
                                <?= Carbon::parse($extrato['data_despesa'])->format('d/m/Y') ?>
                            </span>

                            <span class="valor <?= $extrato['tipo'] == 'entrada' ? 'entrada' : 'saida' ?>">
                                R$ <?= number_format($extrato['valor'], 2, ',', '.') ?>
                            </span>
                        </div>

                        <div class="descricao">
                            <?= $extrato['descricao'] ?>
                        </div>

                        <div class="linha-info">
                            <span class="categoria"><?= $extrato['categoria_nome'] ?></span>
                            <span class="parcelas">
                                <?= ($extrato['numero_parcela'] ? $extrato['numero_parcela'] . '/' . $extrato['total_parcelas'] : '1') ?>
                            </span>
                        </div>

                        <div class="linha-footer">
                            <span class="tipo"><?= $extrato['tipo'] == "entrada" ? $entrada_img : $saida_img ?></span>

                            <div class="acoes">
                                <a href="editarDespesa.php?id_despesa=<?= $extrato['id'] ?>&mes=<?= $mes ?>&ano=<?= $ano ?>"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000">
                                        <path d="M200-200h57l391-391-57-57-391 391v57Zm-80 80v-170l528-527q12-11 26.5-17t30.5-6q16 0 31 6t26 18l55 56q12 11 17.5 26t5.5 30q0 16-5.5 30.5T817-647L290-120H120Zm640-584-56-56 56 56Zm-141 85-28-29 57 57-29-28Z" />
                                    </svg></a>
                                <button class="button-modal"
                                    data-nome="<?= $extrato['descricao'] ?>"
                                    data-id="<?= $extrato['id'] ?>">

                                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000">
                                        <path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>
                <?php } ?>

            </div>

        <?php } ?>

    </footer>


    <?php
    include_once("../html/modal-excluir.php");
    include_once("../js/graficoApex.php");
    ?>

    <script src="../js/filtro-vencimento.js"></script>
    <script src="../js/modal.js"></script>
    <script>
        const toggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    </script>
</body>

</html>