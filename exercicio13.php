<?php
$res = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nums = explode(",", $_POST['nums'] ?? "");
    $cont = 0;
    foreach($nums as $n){
        $n = intval(trim($n));
        if($n === 0) break;
        if($n>=100 && $n<=200) $cont++;
    }
    $res = "Quantidade de números entre 100 e 200: $cont";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 13</title></head>
<body>
  <h2>Exercício 13</h2>
  <form method="post">
    Digite números separados por vírgula (0 para parar):<br>
    <input type="text" name="nums" required style="width:400px"><br><br>
    <button type="submit">Verificar</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong> <?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
