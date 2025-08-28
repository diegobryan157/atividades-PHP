<?php
// index.php
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Exercícios - PHP</title>
</head>
<body>
  <h1>Lista de Exercícios em PHP</h1>
  <ol>
    <?php for($i=1;$i<=20;$i++): ?>
      <li><a href="exercicio<?php echo $i; ?>.php">Exercício <?php echo $i; ?></a></li>
    <?php endfor; ?>
  </ol>
</body>
</html>
