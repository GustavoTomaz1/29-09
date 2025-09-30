<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: entrada.php");
    exit();
}

$servername = 'localhost';
$banco = 'opina';
$username = 'root';
$password = '';
$conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);
$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
</head>
<body>

    <h1>Bem-vindo(a), <?php echo htmlspecialchars($_SESSION['nome']); ?>!</h1>
    <p>
        <a href="cadastro_produto.php">Cadastrar Novo Produto</a> | 
        <a href="sair.php">Sair</a>
    </p>

    <hr>

    <h2>Produtos Cadastrados</h2>

    <?php
        $sql_produtos = "SELECT p.id, p.nome AS nome_produto, u.nome AS nome_criador 
                         FROM produtos p 
                         JOIN usuarios u ON p.id_criador = u.id 
                         ORDER BY p.id DESC";
        
        $sth_produtos = $conexao->prepare($sql_produtos);
        $sth_produtos->execute();
        $produtos = $sth_produtos->fetchAll(PDO::FETCH_ASSOC);

        if (count($produtos) > 0) {
            echo "<table border='1' cellpadding='5' cellspacing='0' style='width:100%; border-collapse: collapse;'>";
            echo "<thead><tr><th>Nome do Produto</th><th>Cadastrado por</th><th>Ações</th><th>Comentários</th></tr></thead>";
            echo "<tbody>";

            $sql_comentarios = "SELECT c.comentario, u.nome AS nome_comentador 
                                FROM comentarios c 
                                JOIN usuarios u ON c.id_comentador = u.id 
                                WHERE c.id_produto = ? 
                                ORDER BY c.id ASC";
            $sth_comentarios = $conexao->prepare($sql_comentarios);

            foreach ($produtos as $produto) {
                echo "<tr style='vertical-align: top;'>";
                echo "<td>" . htmlspecialchars($produto['nome_produto']) . "</td>";
                echo "<td>" . htmlspecialchars($produto['nome_criador']) . "</td>";
                echo "<td><a href='cadastro_comentario.php?id_produto=" . $produto['id'] . "'>Comentar</a></td>";
                
                echo "<td>";
                $sth_comentarios->execute([$produto['id']]);
                $comentarios = $sth_comentarios->fetchAll(PDO::FETCH_ASSOC);

                if (count($comentarios) > 0) {
                    echo "<ul>";
                    foreach ($comentarios as $comentario) {
                        echo "<li>";
                        echo "<strong>" . htmlspecialchars($comentario['nome_comentador']) . ":</strong> ";
                        echo htmlspecialchars($comentario['comentario']);
                        echo "</li>";
                    }
                    echo "</ul>";
                } else {
                    echo "Nenhum comentário.";
                }
                echo "</td>";

                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p>Nenhum produto cadastrado ainda.</p>";
        }

        $conexao = null;
    ?>
    
</body>
</html>