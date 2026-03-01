<?php

class DespesaController
{

    private $pdo;
    private $id_usuario;
    public $ano;
    public $mes;

    public function __construct($pdo, $id_usuario)
    {
        $this->pdo = $pdo;
        $this->id_usuario = $id_usuario;
    }

    public function categoriaTransacao()
    {
        $sql = "SELECT * FROM categoria";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function exibirDespesa($id_despesa)
    {
        $sql = $this->pdo->prepare("
        SELECT 
                d.id,
                d.data_despesa,
                 d.descricao,
                d.valor,
                d.tipo,
                c.id AS id_categoria,
        c.nome AS categoria_nome
        FROM despesa d 
        JOIN categoria c ON d.id_categoria = c.id 
        WHERE d.id = :id_despesa
    ");
        $sql->bindValue(":id_despesa", $id_despesa);
        $sql->execute();

        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    //Consultar todos os gastos
    public function extratoMes($mes, $ano)
    {
        $extrato = "
                   SELECT 
            d.id,
            d.data_despesa,
            d.descricao,
            d.valor,
            d.tipo,
            c.nome AS categoria_nome,
            d.numero_parcela,
            d.total_parcelas
        FROM despesa d
        LEFT JOIN categoria c 
            ON d.id_categoria = c.id
        WHERE MONTH(d.data_despesa) = :mes_despesa
        AND YEAR(d.data_despesa) = :ano_despesa
        AND d.id_usuario = :id_usuario
        ORDER BY d.data_despesa ASC
    ";

        $stmt = $this->pdo->prepare($extrato);
        $stmt->bindValue(":id_usuario", $this->id_usuario);
        $stmt->bindValue(":ano_despesa", $ano);
        $stmt->bindValue(":mes_despesa", $mes);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Consultar despesas pelo tipo (saida ou entrada)
    public function consultaTransacao($tipo, $mes, $ano)
    {
        $sql = "SELECT SUM(valor) as total FROM despesa WHERE tipo = :tipo AND MONTH(data_despesa) = :mes_despesa AND YEAR(data_despesa) = :ano_despesa AND id_usuario = :id_usuario";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":tipo", $tipo);
        $stmt->bindValue(":ano_despesa", $ano);
        $stmt->bindValue(":mes_despesa", $mes);
        $stmt->bindValue(":id_usuario", $this->id_usuario);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    //Consultar próximos vencimentos
    public function proximosVencimentos($inicio, $fim, $mes, $ano)
    {
        $gastos = "SELECT valor, data_despesa, descricao FROM despesa WHERE tipo = 'saida' AND id_usuario = :id_usuario AND MONTH(data_despesa) = :mes_despesa AND YEAR(data_despesa) = :ano_despesa AND DAY(data_despesa) BETWEEN :dia_inicio AND :dia_fim
        ORDER BY data_despesa ASC";
        $stmt = $this->pdo->prepare($gastos);
        $stmt->bindParam(":id_usuario", $this->id_usuario);
        $stmt->bindParam(":ano_despesa", $ano);
        $stmt->bindParam(":mes_despesa", $mes);
        $stmt->bindParam(":dia_inicio", $inicio);
        $stmt->bindParam(":dia_fim", $fim);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Consultar saldo em um intervalo de dias
    public function calcularSaldo($inicio, $fim, $mes, $ano)
    {
        $saldo = "SELECT SUM(valor) as saldo FROM despesa WHERE tipo = 'entrada' AND id_usuario = :id_usuario
        AND MONTH(data_despesa) = :mes_despesa AND YEAR(data_despesa) = :ano_despesa AND DAY(data_despesa) BETWEEN :dia_inicio AND :dia_fim";
        $stmt = $this->pdo->prepare($saldo);
        $stmt->bindParam(":id_usuario", $this->id_usuario);
        $stmt->bindParam(":ano_despesa", $ano);
        $stmt->bindParam(":mes_despesa", $mes);
        $stmt->bindParam(":dia_inicio", $inicio);
        $stmt->bindParam(":dia_fim", $fim);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    //Informações de gastos/receitas organizados por categoria no grafico
    public function graficoApex($mes, $ano, $tipo)
    {
        $sql = $this->pdo->prepare("
                SELECT 
    c.id AS categoria_id,
    c.nome AS categoria_nome,
    SUM(d.valor) AS total
FROM despesa d
JOIN categoria c 
    ON d.id_categoria = c.id
WHERE MONTH(d.data_despesa) = :mes_despesa
AND YEAR(d.data_despesa) = :ano_despesa
AND d.id_usuario = :id_usuario AND tipo = :tipo
GROUP BY c.id, c.nome
ORDER BY total DESC
");

        $sql->bindValue(":id_usuario", $this->id_usuario);
        $sql->bindValue(":mes_despesa", $mes);
        $sql->bindValue(":ano_despesa", $ano);
        $sql->bindValue(":tipo", $tipo);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
}
