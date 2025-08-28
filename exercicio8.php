<?php
$res = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $num = intval($_POST['num'] ?? 0);
    $produto = 1;
    for($i=1;$i<=$num;$i++){
        $res .= "$i ";
        $produto *= $i;
    }
    $res .= "<br>Produto: $produto";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 8</title></head>
<body>
  <h2>Exercício 8</h2>
  <form method="post">
    Número: <input type="number" name="num" min="1" required>
    <br><br>
    <button type="submit">Calcular</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong><br><?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
