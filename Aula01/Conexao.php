<?php

class Conexao{
    // IP do banco de dados
    private string $servidor = "localhost";
    // Nome da database
    private string $banco = "aula_pdo";
    // Usuário para fazer login no banco
    private string $usuario = "root";
    // Senha pra fazer login no banco
    private string $senha = "";

    // Método de conexão
    public function conectar(){
        // Configuração padrão de banco Mysql / MariaDB
        $dns = "mysql:host=$this->servidor;dbname=$this->banco;charset=utf8mb4";   // Características e tipo de banco utilizado

        // Criando objeto da classe PDO
        $conexao = new PDO(
            $dns, $this->usuario, $this->senha,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        // Retorna o objeto da Conexão
        return $conexao;
    }
}
?>