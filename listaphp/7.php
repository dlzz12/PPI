<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
       <h1>Tabuada</h1>

    <form method="post">
        Número: <input type="number" name="numero" required>
        <button type="submit">Gerar</button>
    </form>

    <?php
    if (isset($_POST['numero'])) {
        $numero = (int) $_POST['numero'];

        echo "<h2>Tabuada do $numero</h2>";

        for ($i = 1; $i <= 10; $i++) {
            echo "$numero x $i = " . ($numero * $i) . "<br>";
        }
    }
    ?>
</body>
</html>