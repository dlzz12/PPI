<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Soma de Números</title>
</head>
<body>
    <h1>Soma de Números</h1>
    <form method="post">
        Números (separados por vírgula): <input type="text" name="numeros" placeholder="Ex: 1,2,3,4" required>
        <button type="submit">Somar</button>
    </form>
    <?php
    if (isset($_POST['numeros'])) {
     $texto = $_POST['numeros'];
        $lista = explode(",", $texto);
      
  $soma = 0;
        foreach ($lista as $n) {
            $soma += (float) trim($n);
        }
        echo "<h2>Números: " . htmlspecialchars($texto) . "</h2>";
        echo "<h2>Soma: $soma</h2>";
    }
    ?>
</body>
</html>
