<?php
class Orcamento
{
    private $pdo;
    private $id_usuario;

    public function __construct($pdo, $id_usuario)
    {
        $this->pdo = $pdo;
        $this->id_usuario = $id_usuario;
    }

        public function ExibirOrcamentos()
    {
        $sql = "SELECT id, nome FROM orcamento WHERE id_usuario = :id_usuario";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id_usuario", $this->id_usuario);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    public function exibirNomeOrcamento($id_orcamento)
    {
        $sql = "SELECT id, nome FROM orcamento WHERE id = :id_orcamento AND id_usuario = :id_usuario";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id_usuario", $this->id_usuario);
        $stmt->bindValue(":id_orcamento", $id_orcamento);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function ExibirItemOrcamento($id_orcamento)
    {
        $sql = "SELECT * FROM itens_orcamentos WHERE id_orcamento = :id_orcamento AND id_usuario = :id_usuario";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id_orcamento", $id_orcamento);
        $stmt->bindValue(":id_usuario", $this->id_usuario);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function somarTotal($id_orcamento)
    {
        $sql = "SELECT SUM(valor_item) as total FROM itens_orcamentos WHERE id_orcamento = :id_orcamento AND id_usuario = :id_usuario";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id_orcamento", $id_orcamento);
        $stmt->bindValue(":id_usuario", $this->id_usuario);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function SomarTotalStatus($id_orcamento)
    {
        $sql = "
            SELECT 
                status_item,
                SUM(valor_item) AS total
            FROM itens_orcamentos
            WHERE id_orcamento = :id_orcamento
            AND id_usuario = :id_usuario
            GROUP BY status_item
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id_orcamento", $id_orcamento);
        $stmt->bindValue(":id_usuario", $this->id_usuario);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
