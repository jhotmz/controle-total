<?php


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acesso inválido. Use o formulário.");
}
    require_once "../controllers/DespesaController.php";
    include("../script/conecta.php");


    session_start();
    //id usuário
    $usuario_id = trim($_POST['usuario_id']);

    $descricao_saldo = trim($_POST['nome_saldo'] ?? '');
    $valor = trim($_POST['valor_saldo']  ?? '');
    $data = trim($_POST['data_saldo']  ?? '');
    $categoria_saldo = trim($_POST['categoria_saldo']  ?? '');
    $tipo = "entrada";

    $valorAtualizado = str_replace(',', '.', $valor);

     // 3. Validações básicas
    $erros = [];

    if (empty($descricao_saldo)) {
        $erros[] = "A descrição é obrigatória.";
    }

    if (empty($valorAtualizado)) {
        $erros[] = "O valor é obrigatório.";
    }else if(!filter_var($valorAtualizado, FILTER_VALIDATE_FLOAT)){
        $erros[] = "Valor inválido!";
    }

    if (empty($categoria_saldo)) {
        $erros[] = "A categoria é obrigatória.";
    }

      if (empty($data)) {
        $erros[] = "A data é obrigatória.";
    }

    if ($tipo !== "entrada") {
        $erros[] = "Tipo de dado inválido.";
    }
    

    if (!empty($erros)) {
        $_SESSION['msg'] = "<p style='color:red;'>" . implode("<br>", $erros) . "</p>";
        header("Location: ../pag/adicionarSaldo.php");
        exit;
    }

   //Instanciar banco de dados
    $Dbh = new Dbh();
    $pdo = $Dbh->getPdo();

    //Adicionar saldo no banco de dados
    $adicionar_saldo = $pdo->prepare("INSERT INTO despesa (descricao, tipo, data_despesa, valor, id_usuario, id_categoria) VALUES (:nome, :tipo, :data_despesa, :valor, :usuario_id, :id_categoria)");
    $adicionar_saldo->bindParam(":nome", $descricao_saldo);
    $adicionar_saldo->bindParam(":tipo", $tipo);
    $adicionar_saldo->bindParam(":valor", $valorAtualizado);
    $adicionar_saldo->bindParam(":data_despesa", $data);
    $adicionar_saldo->bindParam(":usuario_id", $usuario_id);
    $adicionar_saldo->bindParam(":id_categoria", $categoria_saldo);
    
    //Se adicionar saldo
    $adicionar_saldo->execute();
    if($adicionar_saldo->rowCount() > 0){
         $_SESSION['msg'] = "<p style=color:green>Sucesso ao adicionar saldo!</p>";
        header("location: ../pag/adicionarSaldo.php");
    }
