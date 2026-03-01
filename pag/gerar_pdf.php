<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    Header("location: ../index.php");
    exit;
}

$id_usuario = $_SESSION['user_id'];
include('../script/conecta.php');

$Dbh = new Dbh();
$pdo = $Dbh->getPdo();

$sql = "
    SELECT DISTINCT YEAR(data_despesa) AS ano
    FROM despesa
    WHERE data_despesa IS NOT NULL AND id_usuario = :id_usuario
    ORDER BY ano DESC
";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(":id_usuario", $id_usuario);
$stmt->execute();
$anos = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gerar PDF</title>
<link rel="stylesheet" href="../css/gerar_pdf.css">
</head>

<body>

<div class="card">

<a href="home.php" class="voltar">← Voltar</a>

<h2>Gerar Relatório PDF</h2>

<form action="../php/gerar_pdf.php" method="POST">
<input type="hidden" name="id_usuario" value="<?= $id_usuario ?>">

<div class="form-group">
<label>Mês</label>
<select name="mes_pdf" required>
<option disabled selected>Selecione o mês</option>
<?php
$meses = [
1=>"Janeiro",2=>"Fevereiro",3=>"Março",4=>"Abril",
5=>"Maio",6=>"Junho",7=>"Julho",8=>"Agosto",
9=>"Setembro",10=>"Outubro",11=>"Novembro",12=>"Dezembro"
];
foreach($meses as $num=>$nome){
echo "<option value='$num'>$nome</option>";
}
?>
</select>
</div>

<div class="form-group">
<label>Ano</label>
<select name="ano_pdf" required>
<option disabled selected>Selecione o ano</option>
<?php foreach ($anos as $ano) { ?>
<option value="<?= $ano ?>"><?= $ano ?></option>
<?php } ?>
</select>
</div>

<button type="submit">Gerar PDF</button>
</form>

<?php if(isset($_SESSION['msg'])){ ?>
<div class="msg"><?= $_SESSION['msg']; ?></div>
<?php unset($_SESSION['msg']); } ?>

</div>

</body>
</html>
