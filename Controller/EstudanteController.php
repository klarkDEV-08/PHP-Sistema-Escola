<?php
require_once '../Model/Estudante.php';
require_once '../config/Database.php';

class EstudanteController {
    private $db;
    private $estudante;

    public function __construct() {
        // Preparar a conexão com DB
        $database = new Database();
        $this->db = $database->getConnection();

        // Instanciar a model de estudante
        $this->estudante = new Estudante($this->db);

    }

    /*Ação*/
    //Listar todos os alunos inicial
    public function listar() {
        $alunos = $this->estudante->buscarTodos();
        
        require_once 'index.php';
    }

    public function salvar() {
        //Verificar se o formulário foi enviado via POST
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'nome' => htmlspecialchars(trim($_POST['nome'])),
                'email' => htmlspecialchars(trim($_POST['email'])),
                'curso' => htmlspecialchars(trim($_POST['curso'])
            ]
        }
    }
}

?>