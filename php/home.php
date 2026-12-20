<?php
session_start();

// sessão

// verifica se o usuário está logado
if (isset($_SESSION['nome'])) {
    $nome = $_SESSION['nome'];
} else {
    // mensagem exibida caso o usuário tente acessar sem ter feito o cadastro ou login
    echo "Você precisa estar logado para acessar essa página";
    exit();
}
?>

<!--- Tela home  --->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h2>Bem-vindo ao sistema!</h2>

    <p>Olá, <?php echo htmlspecialchars($nome); ?>! Seja bem-vindo(a).</p>

    <h3>Menu principal</h3>

    <a href="alteracao.php">Gerenciar usuários</a>

</body>

</html>