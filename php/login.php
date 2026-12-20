<?php
// começa a sessão
session_start();

require '../classes/Usuario.class.php'; // instancia a classe
$usuario = new Usuario(); // cria o objeto

$connection = $usuario->conecta(); // traz a conexão

if ($connection) {
    // se a conexão funcionar traz os dados do preenchidos pelo usuário (email e senha)
    if (isset($_POST['email'])) {
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // checa se o usuário existe, buscando o email no banco de dados
        $user = $usuario->checkUser($email);

        // se o email existe ele checa se e a senha também está correta
        if ($user) {
            $user = $usuario->checkPass($email, $senha);

            // se tiver correta ele leva o usuário pra home
            if ($user) {
                $_SESSION['nome'] = $user['nome'];
                header("Location:home.php");
                exit();
            } else {
                echo "Senha incorreta!"; // caso a senha esteja incorreta
            }

            // se algo não estiver correto ou ele não encontrar o usuário ele exibe uma mensagem de usuário não cadastrado e direciona para o login
        } else {
            echo "Usuário não cadastrado!";
        }
    }
    // se der algum erro ele da a mensagem de banco indisponível e sai
} else {
    echo "<h1>Banco indisponível. Tente novamente mais tarde!</h1>";
    exit();
}

// formulário html da tela de login
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <h2>Tela de Login</h2>

    <form method="post" action="login.php">

        <input type="email" placeholder="Digite seu email" name="email">

        <input type="password" placeholder="Digite sua senha" name="senha">

        <button type="submit">Entrar</button>

        <a href="cadastrar.php">Novo por aqui? Cadastre-se</a>

    </form>
</body>

</html>