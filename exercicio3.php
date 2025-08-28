<?php
$res = null;
if($_SERVER["REQUEST_METHOD"] === "POST"){
  $nome = trim($_POST['nome'] ?? "");
  $sexo = strtolower($_POST['sexo'] ?? "");
  $idade = intval($_POST['idade'] ?? 0);

  if($sexo === "f" && $idade < 25){
    $res = "$nome - ACEITA";
  } else {
    $res = "$nome - NÃO ACEITA";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 3</title></head>
<body>
  <h2>Exercício 3</h2>
  <form method="post">
    Nome: <input type="text" name="nome" required><br><br>
    Sexo:
      <label><input type="radio" name="sexo" value="f" required> Feminino</label>
      <label><input type="radio" name="sexo" value="m" required> Masculino</label>
    <br><br>
    Idade: <input type="number" name="idade" min="0" required><br><br>
    <button type="submit">Verificar</button>
  </form>
  <?php if($res): ?><p><strong>Resultado:</strong> <?= htmlspecialchars($res) ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
