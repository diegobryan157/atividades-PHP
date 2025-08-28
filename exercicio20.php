<?php
$matriz = [];
$pares = [];
$impares = [];
if($_SERVER["REQUEST_METHOD"] === "POST"){
    for($i=0;$i<5;$i++){
        for($j=0;$j<5;$j++){
            $matriz[$i][$j] = intval($_POST["m{$i}{$j}"] ?? 0);
            if($matriz[$i][$j]%2==0) $pares[$i][$j] = $matriz[$i][$j]; else $pares[$i][$j] = "";
            if($matriz[$i][$j]%2!=0) $impares[$i][$j] = $matriz[$i][$j]; else $impares[$i][$j] = "";
        }
    }
}
function mostrarMatriz($m){
    echo "<table border='1' cellpadding='5'>";
    foreach($m as $linha){
        echo "<tr>";
        foreach($linha as $v){
            echo "<td>".($v!==""?$v:"")."</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Exercício 20</title></head>
<body>
  <h2>Exercício 20</h2>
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
    <button type="submit">Gerar matrizes</button>
  </form>
  <?php if($matriz): ?>
    <h3>Matriz original:</h3><?php mostrarMatriz($matriz); ?>
    <h3>Números pares:</h3><?php mostrarMatriz($pares); ?>
    <h3>Números ímpares:</h3><?php mostrarMatriz($impares); ?>
  <?php endif; ?>
  <a href="index.php">Voltar</a>
</body>
</html>
