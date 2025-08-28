<?php
$saida = null;
if($_SERVER["REQUEST_METHOD"] === "POST"){
  $a = floatval($_POST['a'] ?? 0);
  $b = floatval($_POST['b'] ?? 0);
  $c = floatval($_POST['c'] ?? 0);
  $nums = [$a,$b,$c];
  rsort($nums, SORT_NUMERIC);
  $saida = implode(" > ", $nums);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 4</title></head>
<body>
  <h2>Exercício 4</h2>
  <form method="post">
    Número 1: <input type="number" step="any" name="a" required><br><br>
    Número 2: <input type="number" step="any" name="b" required><br><br>
    Número 3: <input type="number" step="any" name="c" required><br><br>
    <button type="submit">Ordenar</button>
  </form>
  <?php if($saida): ?><p><strong>Ordem decrescente:</strong> <?= $saida ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
