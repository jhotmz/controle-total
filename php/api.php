<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once '../script/conecta.php';
require_once "../controllers/DespesaController.php";

$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

$input = json_decode(file_get_contents('php://input'), true);

$id_usuario = $_SESSION['user_id'] ?? '';
$controller = new DespesaController($pdo, $id_usuario);

$dia_inicio = (int) ($input['dia_inicio'] ?? 0);
$dia_fim = (int) ($input['dia_fim'] ?? 0);
$mes = (int) ($input['mes'] ?? 0);
$ano = (int) ($input['ano'] ?? 0);

if (!$mes || !$ano) {
    echo json_encode([
        'success' => false,
        'error' => 'Mês e ano obrigatórios'
    ]);
    exit;
}


try {
    $gastos = "SELECT valor, data_despesa, descricao FROM despesa WHERE tipo = 'saida' AND id_usuario = :id_usuario AND MONTH(data_despesa) = :mes_despesa AND YEAR(data_despesa) = :ano_despesa AND DAY(data_despesa) BETWEEN :dia_inicio AND :dia_fim
        ORDER BY data_despesa ASC";
    $stmt = $pdo->prepare($gastos);
    $stmt->bindParam(":id_usuario", $id_usuario);
    $stmt->bindParam(":ano_despesa", $ano);
    $stmt->bindParam(":mes_despesa", $mes);
    $stmt->bindParam(":dia_inicio", $dia_inicio);
    $stmt->bindParam(":dia_fim", $dia_fim);
    $stmt->execute();
    
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total = 0;

    //Calcular total de gastos
    foreach($resultados as $despesa){
        $total += $despesa['valor'];
    }
    //Instanciar saldo do dia
    $saldoDia = $controller->calcularSaldo($dia_inicio, $dia_fim, $mes, $ano);

  $saldo_atual = 0;
  $totalFormat = number_format($total, "2", "," , ".");
  
//Verificar se existe saldo nos dias
if (!empty($saldoDia)) {
    foreach ($saldoDia as $balanco) {
        $saldo_atual = $balanco['saldo'] - $total;
    }
}


    echo json_encode([
        'success' => true,
        'data'    => $resultados,
        'total' => $totalFormat,
        'saldo' => $saldo_atual,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => $e->getMessage()
    ]);
}
