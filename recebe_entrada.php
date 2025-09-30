<?php

session_start();

$email = $_POST['email'];
$senha_digitada = $_POST['senha'];

$servername = 'localhost';
$banco = 'opina';
$username = 'root';
$password = '';

try {
    $conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

   
    $sql = "SELECT id, nome, senha FROM usuarios WHERE email = ?";
    $sth = $conexao->prepare($sql);
    $sth->bindParam(1, $email);
    $sth->execute();
    $usuario = $sth->fetch(PDO::FETCH_ASSOC);

    
    if ($usuario && password_verify($senha_digitada, $usuario['senha'])) {
        
       
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];

        
        header("Location: mostra.php");
        exit();

    } else {
       
        echo "<h1>Usuário ou senha inválidos.</h1>";
        echo "<a href='entrada.php'>Tentar novamente</a>";
    }

} catch(PDOException $e) {
    echo "Erro: " . $e->getMessage();
}

$conexao = null;
?>