<?php
if($_SERVER['REQUEST_METHOD'] !== "POST"){
    Header("location: ../index.php");
    exit;
}

session_start();
include("../script/conecta.php");
        //Banco de dados
    $Dbh = new Dbh();
    $pdo = $Dbh->getPdo();

    $usuario_id = filter_input(INPUT_POST, 'usuario_id', FILTER_VALIDATE_INT);
    $descricao_despesa = trim($_POST['nome_saldo']  ?? '');
    $valor = trim($_POST['valor_saldo']  ?? '');
    $categoria_saldo = trim($_POST['categoria_saldo']  ?? '');
    $parcelas_despesa = $_POST['parcelas_despesa'] ?? 1;
    $data = trim($_POST['data_saldo']  ?? '');
    $tipo = "saida";
    $valorAtualizado = str_replace(',', '.', $valor);


    $erros = [];
    if(empty($descricao_despesa)){
        $erros[] = "A descrição é obrigatória.";
    }

    if (empty($valorAtualizado)) {
        $erros[] = "O valor é obrigatório.";
    }else if(!filter_var($valorAtualizado, FILTER_VALIDATE_FLOAT)){
        $erros[] = "Valor inválido!";
    }


    if(empty($categoria_saldo)){
        $erros[] = "A categoria é obrigatória.";
    }
    //Caso tenha erros, exibe e retorna na pagina despesa
      if (!empty($erros)) {
        $_SESSION['msg'] = "<p style='color:red;'>" . implode("<br>", $erros) . "</p>";
        header("Location: ../pag/adicionarDespesa.php");
        exit;
    }
    
    $grupo_id = null; // Será setado na primeira inserção
    $valor_parcela = $valorAtualizado;
//For para repetir a inserção da despesa no banco

        for($i = 1; $i <= $parcelas_despesa; $i++){   
     $data_recorrente = date('Y-m-d', strtotime($data . " + " . ($i - 1) . " month")); // Parcela 1: mesma data, 2: +1 mês, etc.
    //Adicionar despesa no banco de dados
    $adicionar_despesa = $pdo->prepare("INSERT INTO despesa (descricao, tipo, data_despesa, valor,
     id_usuario, id_categoria, grupo_id, numero_parcela, total_parcelas) VALUES (:descricao, :tipo, :data_despesa,
      :valor, :usuario_id, :id_categoria, :grupo_id, :numero_parcela, :total_parcelas)");

    $adicionar_despesa->bindValue(":descricao", $descricao_despesa);
    $adicionar_despesa->bindValue(":tipo", $tipo);
    $adicionar_despesa->bindValue(":valor", $valorAtualizado);
    $adicionar_despesa->bindValue(":data_despesa", $data_recorrente);
    $adicionar_despesa->bindValue(":usuario_id", $usuario_id);
    $adicionar_despesa->bindValue(":id_categoria", $categoria_saldo);
    $adicionar_despesa->bindValue(":grupo_id", $grupo_id);
    $adicionar_despesa->bindValue(":numero_parcela", $i);
    $adicionar_despesa->bindValue(":total_parcelas", $parcelas_despesa);
    $adicionar_despesa->execute();
    
// Na primeira inserção, pega o ID e usa como grupo_id para usar como um só (posso editar/excluir todos com o grupo_id)
    if ($i === 1) {
        $grupo_id = $pdo->lastInsertId();
        // Atualiza a primeira linha com o grupo_id (para ela apontar para si mesma)
        $update_primeira = $pdo->prepare("UPDATE despesa SET grupo_id = :grupo_id WHERE id = :id");
        $update_primeira->execute([':grupo_id' => $grupo_id, ':id' => $grupo_id]);
    }
}

$_SESSION['msg'] = "<p style='color:green;'>Despesa adicionada com sucesso! ($parcelas_despesa parcelas de R$ " . number_format($valor_parcela, 2, ',', '.') . " cada)</p>";
header("Location: ../pag/adicionarDespesa.php");
exit;


