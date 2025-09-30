<?php

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$servername = 'localhost';
$banco = 'opina';
$username = 'root';
$password = '';

$conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";

$sth = $conexao->prepare($sql);

$sth->bindParam(1, $nome);
$sth->bindParam(2, $email);
$sth->bindParam(3, $senhaHash);

$resultado = $sth->execute();

if ($resultado) {
    echo "Usuário salvo com sucesso!";
} else {
    echo "Ocorreu um erro ao salvar o usuário. Verifique se o e-mail já foi cadastrado.";
   
}

$conexao = null;

?>
<br><br>
<a href="entrada.php">Ir para o Login</a>