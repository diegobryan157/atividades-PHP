<?php
$res = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $vezes = intval($_POST['vezes'] ?? 0);
    for($i=0;$i<$vezes;$i++){
        $res .= "SOL ";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 9</title></head>
<body>
  <h2>Exercício 9</h2>
  <form method="post">
    Quantas vezes imprimir "SOL": <input type="number" name="vezes" min="1" required>
    <br><br>
    <button type="submit">Imprimir</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong><br><?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
