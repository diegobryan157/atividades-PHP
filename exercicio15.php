<?php
$tempo = 0;
$massa = 1; // massa inicial
while($massa >= 0.10){
    $massa *= 0.75;
    $tempo += 30; // segundos
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 15</title></head>
<body>
  <h2>Exercício 15</h2>
  <p>Tempo necessário para massa ser menor que 0.10: <strong><?= $tempo ?> segundos</strong></p>
  <a href="index.php">Voltar</a>
</body>
</html>
