<?php
$res = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $palavra = strtoupper(trim($_POST['palavra'] ?? ""));
    $res .= "$palavra<br>";
    for($i=2;$i<=strlen($palavra);$i++){
        $linha = "";
        for($j=0;$j<$i;$j++){
            $linha .= "$palavra ";
        }
        $res .= $linha."<br>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 12</title></head>
<body>
  <h2>Exercício 12</h2>
  <form method="post">
    Palavra: <input type="text" name="palavra" required><br><br>
    <button type="submit">Imprimir</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong><br><?= $res ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
