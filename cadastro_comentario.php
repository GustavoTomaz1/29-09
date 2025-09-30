<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: entrada.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comentario = $_POST['comentario'];
    $id_produto = $_POST['id_produto'];
    $id_comentador = $_SESSION['id'];

    $servername = 'localhost';
    $banco = 'opina';
    $username = 'root';
    $password = '';
    $conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);

    $sql = "INSERT INTO comentarios (comentario, id_produto, id_comentador) VALUES (?, ?, ?)";
    $sth = $conexao->prepare($sql);
    $resultado = $sth->execute([$comentario, $id_produto, $id_comentador]);

    if ($resultado) {
        echo "<h1>Comentário salvo com sucesso!</h1>";
    } else {
        echo "<h1>Erro ao salvar o comentário.</h1>";
    }

    echo "<a href='mostra.php'>Voltar para a lista de produtos</a>";
    exit();
}

$id_produto_url = 0;
if (isset($_GET['id_produto'])) {
    $id_produto_url = (int) $_GET['id_produto'];
}

if ($id_produto_url <= 0) {
    echo "ID do produto inválido!";
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Comentário</title>
</head>
<body>

    <h1>Deixar um comentário</h1>
    <p><a href="mostra.php">Voltar para a lista</a></p>

    <form method="POST" action="">
        <input type="hidden" name="id_produto" value="<?php echo $id_produto_url; ?>">
        <label for="comentario">Seu comentário:</label><br>
        <textarea name="comentario" id="comentario" rows="5" cols="40" required></textarea><br><br>
        <input type="submit" value="Salvar Comentário">
    </form>

</body>
</html>