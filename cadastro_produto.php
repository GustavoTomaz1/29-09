<?php
session_start();

    
    $nome_produto = $_POST['nome'];
    $id_criador = $_SESSION['id'];

  
    if (!empty($nome_produto)) {
        
        $servername = 'localhost';
        $banco = 'opina';
        $username = 'root';
        $password = '';
        $conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);
        
     
        $sql = "INSERT INTO produtos (nome, id_criador) VALUES (?, ?)";
        $sth = $conexao->prepare($sql);
        $sth->execute([$nome_produto, $id_criador]);

        header("Location: mostra.php");
        exit();

    } else {
        $mensagem_erro = "O nome do produto não pode estar vazio.";
    }

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
</head>
<body>
    
    <h1>Cadastrar Novo Produto</h1>
    <p><a href="mostra.php">Voltar para a lista</a></p>

    <?php if (isset($mensagem_erro)): ?>
        <p style="color: red;"><?php echo $mensagem_erro; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="nome">Nome do Produto:</label><br>
        <input type="text" id="nome" name="nome" size="50" required><br><br>

        <input type="submit" value="Cadastrar Produto">
    </form>

</body>
</html>