<?php
$res = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $num = intval($_POST['num'] ?? 0);
    $meses = [
        1=>"Janeiro",2=>"Fevereiro",3=>"Março",4=>"Abril",
        5=>"Maio",6=>"Junho",7=>"Julho",8=>"Agosto",
        9=>"Setembro",10=>"Outubro",11=>"Novembro",12=>"Dezembro"
    ];
    $res = $meses[$num] ?? "Não existe mês com este número";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 6</title></head>
<body>
  <h2>Exercício 6</h2>
  <form method="post">
    Número do mês (1-12): <input type="number" name="num" required min="1" max="12">
    <br><br>
    <button type="submit">Verificar</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong> <?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
