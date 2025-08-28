<?php
$res = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nums = explode(",", $_POST['nums'] ?? "");
    foreach($nums as $n){
        $n = intval(trim($n));
        $tipo = ($n%2===0)?"Par":"Ímpar";
        $res .= "$n - $tipo<br>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 16</title></head>
<body>
  <h2>Exercício 16</h2>
  <form method="post">
    Digite 15 números separados por vírgula:<br>
    <input type="text" name="nums" required style="width:400px"><br><br>
    <button type="submit">Verificar</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong><br><?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
