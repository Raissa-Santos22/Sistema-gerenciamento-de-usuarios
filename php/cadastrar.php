<?php
session_start();

// começa a sessão
require '../classes/Usuario.class.php'; // instancia a classe
$usuario = new Usuario(); // cria o o objeto usuario

// traz os dados do usuario digitados no formulário 
if (isset($_POST['nome'])) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    // verifica se algum campo está vazio
    if (empty($nome) || empty($email) || empty($senha)) {
        echo "Preencha todos os campos";
    } else {
        $nome = addslashes($nome);
        $email = addslashes($email);
        $senha = md5(addslashes($senha)); // criptografa a senha

        $conn = $usuario->conecta(); // traz o método da conexão com o banco de dados

        // condições
        if ($conn) {

            // se ele conseguir conectar com o banco ele vai checar se o usuário já existe antes de cadastrar usando o método checkUser e vendo se existe algum usuário no banco com aquele email
            $user = $usuario->checkUser($email);

            if (!$user) {

                // se ele não encontrar ele vai inserir um novo usuário com nome, email e senha
                $user = $usuario->inserirUsuario($nome, $email, $senha);

                if ($user) {

                    // se ele cadastrar ele vai direcionar o usuário pra home criando uma sessão
                    $_SESSION['nome'] = $nome;
                    header("Location:home.php");
                    exit();
                } else {

                    // mensagem de erro caso o cadastro não seja realizado
                    echo "<h1>Erro ao cadastrar o Usuario</h1>";
                }

                // else da verificação, se ele encontrar aquele email não deixa cadastrar 2x e manda o usuário fazer o login, pois aquele usuário já existe
            } else {
                echo "<h1>Usuario JA CADASTRADO. Vá para o login</h1>";
            }
        } else {

            // mensagem caso o banco estiver indisponível
            echo "Banco indisponível, tente mais tarde";
        }
    }
}

?>

<!--- formulário html para cadastro do usuário, com nome, email e senha -->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuario</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <h2>Cadastro de Usuarios</h2>

    <form action="cadastrar.php" method="post">

        <input type="text" name="nome" placeholder="Informe o nome">

        <input type="text" name="email" placeholder="Informe o email">

        <input type="password" name="senha" placeholder="Informe a senha">

        <button type="submit">Cadastrar</button>

        <a href="login.php">Já tem conta? Faça o login</a>

    </form>
</body>

</html>