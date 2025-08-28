<?php
$recibo = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $livro = $_POST['livro'] ?? "";
    $tipo = strtolower($_POST['tipo'] ?? "");
    $dias = ($tipo === "professor") ? 10 : 3;
    $recibo = "Livro: $livro <br>Tipo: $tipo <br>Prazo de devolução: $dias dias";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 7</title></head>
<body>
  <h2>Exercício 7</h2>
  <form method="post">
    Nome do livro: <input type="text" name="livro" required><br><br>
    Tipo de usuário:
      <label><input type="radio" name="tipo" value="professor" required> Professor</label>
      <label><input type="radio" name="tipo" value="aluno" required> Aluno</label>
    <br><br>
    <button type="submit">Gerar Recibo</button>
  </form>
  <?php if($recibo): ?><p><strong>Recibo:</strong><br><?= $recibo ?></p><?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
