<?php
$resultado = null;
if($_SERVER["REQUEST_METHOD"] === "POST"){
  $n1 = floatval($_POST['n1'] ?? 0);
  $n2 = floatval($_POST['n2'] ?? 0);
  $soma = $n1 + $n2;
  $resultado = ($soma > 20) ? $soma + 8 : $soma - 5;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 1</title></head>
<body>
  <h2>Exercício 1</h2>
  <form method="post">
    Número 1: <input type="number" step="any" name="n1" required><br><br>
    Número 2: <input type="number" step="any" name="n2" required><br><br>
    <button type="submit">Calcular</button>
  </form>
  <?php if($resultado !== null): ?>
    <p><strong>Resultado:</strong> <?= $resultado ?></p>
  <?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
