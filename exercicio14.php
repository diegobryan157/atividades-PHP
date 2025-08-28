<?php
$anos = 0;
$chico = 150; // cm
$juca = 110;  // cm
while($juca <= $chico){
    $chico += 2;
    $juca += 3;
    $anos++;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 14</title></head>
<body>
  <h2>Exercício 14</h2>
  <p>Serão necessários <strong><?= $anos ?></strong> anos para que Juca seja maior que Chico.</p>
  <a href="index.php">Voltar</a>
</body>
</html>
