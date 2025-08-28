<?php
$res = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $v1 = array_map('intval', array_map('trim', explode(",", $_POST['v1'] ?? "")));
    $v2 = array_map('intval', array_map('trim', explode(",", $_POST['v2'] ?? "")));
    $nao_comuns = array_merge(array_diff($v1,$v2), array_diff($v2,$v1));
    $res = implode(", ", $nao_comuns);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 18</title></head>
<body>
  <h2>Exercício 18</h2>
  <form method="post">
    Vetor 1 (10 números separados por vírgula):<br>
    <input type="text" name="v1" required style="width:400px"><br><br>
    Vetor 2 (10 números separados por vírgula):<br>
    <input type="text" name="v2" required style="width:400px"><br><br>
    <button type="submit">Calcular</button>
  </form>
  <?php if($res): ?><p><strong>Números não comuns:</strong><br><?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
