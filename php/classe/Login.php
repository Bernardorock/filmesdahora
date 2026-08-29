<?php
namespace App;
use App\Conexao;
use PDO;

class Login
{ public $conectarBanco;
    public function __construct()
    {
        $this->conectarBanco = new Conexao();
    }

    public function verificarLogin($nome, $senha)
    {   $ativo = 's';
        $sql = 'select idcleinte from cliente where nomecliente = ? and senha = ? and ativo = ?';
        $consulta = $this->conectarBanco->conectar()->prepare($sql);
        $consulta->bindParam(1, $nome);
        $consulta->bindParam(2, $senha);
        $consulta->bindParam(3, $ativo);
        $consulta->execute();

        $cliente = $consulta->fetch(PDO::FETCH_ASSOC);

        if(!$cliente){
            echo 'Try again: Possível erro de Login ou Senha ';
            echo '<br>';
            echo 'Caso já exista Login para sua conta, verifique se ';
            echo '<br>';
            echo 'Seu Usuário está ativado';
        }else{
            return header('Location: /../view/pInicial.php');
        }
    }
}