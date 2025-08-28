<?php
$res = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $positivos = 0;
    $negativos = 0;
    $numeros = explode(",", $_POST['nums'] ?? "");
    foreach($numeros as $n){
        $n = intval(trim($n));
        if($n > 0) $positivos += $n;
        if($n < 0) $negativos++;
    }
    $res = "Soma dos positivos: $positivos <br>Total de números negativos: $negativos";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 10</title></head>
<body>
  <h2>Exercício 10</h2>
  <form method="post">
    Digite 20 números separados por vírgula:<br>
    <input type="text" name="nums" required style="width:400px"><br><br>
    <button type="submit">Calcular</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong><br><?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
