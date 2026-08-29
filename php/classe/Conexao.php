<?php
 namespace App;
 use PDO;
 use PDOException;

 class Conexao
 {
    public $usuario;
    public $senha;
    public $banco;
    public $host;

    public function __construct
    (
        $usuario = 'root',
        $senha = '268179987',
        $banco = 'filmes_da_hora',
        $host = 'localhost'
    )
    {
        $this->usuario = $usuario;
        $this->senha = $senha;
        $this->banco = $banco;
        $this->host = $host;   
    }

    public function conectar()
    {
        try
        {
            $conn = new PDO
            (
                "mysql:host={$this->host};dbname={$this->banco};charset=utf8mb4",
                    $this->usuario,
                    $this->senha
            );

            return $conn;
        }catch(PDOException $e)
        {
            echo 'erro de conexão ao banco: ' . $e->getMessage();
        }
    }
 }
 
 

 