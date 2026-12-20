<?php
// instancia a classe
require '../classes/Usuario.class.php';

// cria o objeto e a conexão
$usuario = new Usuario();
$usuario->conecta();

// traz os dados do usuário pelo id
if (isset($_POST['id'])) {

    $id = $_POST['id'];
    $nome = ($_POST['nome']);
    $email = ($_POST['email']);

    // chama o método alterar usuario
    $usuario->alterarUsuario($id, $nome, $email);
    // manda pra tela de alteração
    header("Location: alteracao.php");
    exit;
} else {
    // mensagem exibida caso não seja possível alterar o usuário
    echo "Não foi possível alterar ou usuario.";
}
