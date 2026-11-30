<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$conn = mysqli_connect("localhost", "root", "");
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS cadastro");
mysqli_select_db($conn, "cadastro");
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS usuarios (id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(100), email VARCHAR(100), telefone VARCHAR(20))");

if ($_POST) {
    $sql = "INSERT INTO usuarios (nome, email, telefone) VALUES ('$_POST[nome]', '$_POST[email]', '$_POST[telefone]')";
    if (mysqli_query($conn, $sql)) {
        echo "Cadastrado com sucesso!";
    } else {
        echo "Erro: " . mysqli_error($conn);
    }
}
?>

<form method="post">
    Nome: <input name="nome"><br>
    E-mail: <input name="email"><br>
    Telefone: <input name="telefone"><br>
    <button>Cadastrar</button>
</form>

<?php
$resultado = mysqli_query($conn, "SELECT * FROM usuarios");

if (mysqli_num_rows($resultado) > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th></tr>";
    while ($l = mysqli_fetch_assoc($resultado)) {
        echo "<tr><td>$l[id]</td><td>$l[nome]</td><td>$l[email]</td><td>$l[telefone]</td></tr>";
    }
    echo "</table>";
} else {
    echo "A tabela está vazia.";
}
?>
</body>
</html>