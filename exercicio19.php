<?php
$matriz = [];
$diagonal = [];
if($_SERVER["REQUEST_METHOD"] === "POST"){
    for($i=0;$i<5;$i++){
        for($j=0;$j<5;$j++){
            $matriz[$i][$j] = intval($_POST["m{$i}{$j}"] ?? 0);
            if($i==$j) $diagonal[] = $matriz[$i][$j];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 19</title></head>
<body>
  <h2>Exercício 19</h2>
  <form method="post">
    <table>
    <?php for($i=0;$i<5;$i++): ?>
      <tr>
      <?php for($j=0;$j<5;$j++): ?>
        <td><input type="number" name="m<?=$i?><?=$j?>" required style="width:50px"></td>
      <?php endfor; ?>
      </tr>
    <?php endfor; ?>
    </table><br>
    <button type="submit">Mostrar diagonal</button>
  </form>
  <?php if($diagonal): ?>
    <p><strong>Diagonal principal:</strong> <?= implode(", ", $diagonal) ?></p>
  <?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
