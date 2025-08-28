<?php
$res = null;
if($_SERVER["REQUEST_METHOD"] === "POST"){
  $a = floatval($_POST['a'] ?? 0);
  $b = floatval($_POST['b'] ?? 0);
  $c = floatval($_POST['c'] ?? 0);

  if($a <= 0 || $b <= 0 || $c <= 0){
    $res = "Lados inválidos.";
  } elseif($a < $b + $c && $b < $a + $c && $c < $a + $b){
    if($a == $b && $b == $c){
      $res = "Triângulo Equilátero";
    } elseif($a == $b || $a == $c || $b == $c){
      $res = "Triângulo Isósceles";
    } else {
      $res = "Triângulo Escaleno";
    }
  } else {
    $res = "Os lados não formam um triângulo.";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 5</title></head>
<body>
  <h2>Exercício 5</h2>
  <form method="post">
    Lado A: <input type="number" step="any" name="a" required><br><br>
    Lado B: <input type="number" step="any" name="b" required><br><br>
    Lado C: <input type="number" step="any" name="c" required><br><br>
    <button type="submit">Classificar</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong> <?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
