<?php
// Classe Usuário
class Usuario
{
    // atributos
    private $id;
    private $nome;
    private $email;
    private $senha;
    private $pdo;

    // metodo de conexão com o banco de dados
    public function conecta()
    {
        $dns = "mysql:dbname=etimUsuario;host=localhost"; // tipo e nome e local do banco de dados
        $userName = "root"; // usuário do banco
        $userPass = ""; // senha do banco

        // tentar fazer a conexão 
        try {
            $this->pdo = new PDO($dns, $userName, $userPass);
            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }

    // metodo de inserir o usuário
    public function inserirUsuario($nome, $email, $senha)
    {
        // passo 1 - Criar uma variável com a consulta SQL
        $sql = 'INSERT INTO usuario SET nome = :n, email = :e, senha = :s';

        // passo 2 - Passar essa consulta para o metodo prepare do pdo
        $stmt = $this->pdo->prepare($sql);

        // passo 3 - Para cada apelido, criar o bindValue
        $stmt->bindValue(":e", $email);
        $stmt->bindValue(":n", $nome);
        $stmt->bindValue(":s", $senha);

        // passo 4 - Executar o comando e retornar verdadeiro ou falso
        return $stmt->execute();
    }

    // método de checar se o usuario já está cadastrado no banco de dados
    public function checkUser($email)
    {
        $sql  = "SELECT * FROM usuario WHERE email = :e";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":e", $email);
        $stmt->execute();

        // retorna os dados, organiza em uma array e devolve os dados respectivos achados
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // método para checar se a senha está correta

    public function checkPass($email, $senha)
    {
        $sql = "SELECT * FROM usuario WHERE email = :e AND senha = :s";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":e", $email);
        $stmt->bindValue(":s", md5($senha));
        $stmt->execute();

        // retorna os dados, organiza em uma array e devolve os dados respectivos achados
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // método de listar os usuarios
    public function listarUsuarios()
    {
        $sql = "SELECT * FROM usuario";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // método de alterar o usuário
    public function alterarUsuario($id, $nome, $email,)
    {
        $sql = "UPDATE usuario SET nome = :n, email = :e  WHERE id = :i";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":n", $nome);
        $stmt->bindValue(":e", $email);
        $stmt->bindValue(":i", $id);

        return $stmt->execute();
    }


    // método de localizar o usuário cadastrado no banco
    public function localizarUsuario($id)
    {
        $sql = "SELECT * FROM usuario WHERE id = :i";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":i", $id);
        $stmt->execute();
        return $stmt->fetch();
    }
}
