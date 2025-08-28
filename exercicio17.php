<?php
$res = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nums = explode(",", $_POST['nums'] ?? "");
    $nums = array_map('intval', array_map('trim', $nums));
    $maior = max($nums);
    $menor = min($nums);
    $pares = 0;
    $soma = 0;
    foreach($nums as $n){
        if($n % 2 === 0) $pares++;
        $soma += $n;
    }
    $perc_pares = ($pares/count($nums))*100;
    $media = $soma/count($nums);
    $res = "Maior: $maior<br>Menor: $menor<br>Percentual de pares: ".round($perc_pares,2)."%<br>Média: $media";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 17</title></head>
<body>
  <h2>Exercício 17</h2>
  <form method="post">
    Digite 20 números separados por vírgula:<br>
    <input type="text" name="nums" required style="width:400px"><br><br>
    <button type="submit">Calcular</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong><br><?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
