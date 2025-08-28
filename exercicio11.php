<?php
$res = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $num = intval($_POST['num'] ?? 0);
    for($i=1;$i<=10;$i++){
        $res .= "$num x $i = ".($num*$i)."<br>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 11</title></head>
<body>
  <h2>Exercício 11</h2>
  <form method="post">
    Número: <input type="number" name="num" required>
    <br><br>
    <button type="submit">Calcular Tabuada</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong><br><?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
