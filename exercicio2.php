<?php
$msg = null;
if($_SERVER["REQUEST_METHOD"] === "POST"){
  $n = intval($_POST['n'] ?? 0);
  if($n % 10 === 0){
    $msg = "Divisível por 10";
  } elseif($n % 5 === 0){
    $msg = "Divisível por 5";
  } elseif($n % 2 === 0){
    $msg = "Divisível por 2";
  } else {
    $msg = "Não é divisível por 10, 5 ou 2";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 2</title></head>
<body>
  <h2>Exercício 2</h2>
  <form method="post">
    Número: <input type="number" name="n" required>
    <br><br>
    <button type="submit">Verificar</button>
  </form>
  <?php if($msg): ?><p><strong>Resultado:</strong> <?= $msg ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
