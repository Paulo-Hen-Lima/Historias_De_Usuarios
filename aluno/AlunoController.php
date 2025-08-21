<?php
require_once '../db.php';

$alunoController=new AlunoController();

$acao = $_GET['acao'] ?? 'index';
switch ($acao) {
    case 'novo':
        $alunoController -> novo();
        break;
    case 'editar':
        $alunoController -> editar();
        break;
    case 'salvar':
        $alunoController -> salvar();
        break;
    case 'excluir':
        $alunoController -> excluir();
        break;
    default:
        $alunoController -> index();
}


class AlunoController {

    public function index() {
        $pdo = getConnection();
        $stmt = $pdo->query("SELECT * FROM alunos");
        $alunos = [];
        while ($linha = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $alunos[] = [
                            'id' => $linha['id'], 
                            'nome' => $linha['nome'], 
                            'email' => $linha['email'],
                            'senha' => $linha['senha']
            ];
        }
        include '../_cabecalho.php';
        include 'ListaAluno.php';
        include '../_rodape.php';
    }

    public function novo() {
        include '../_cabecalho.php';
        include 'FormAluno.php';
        include '../_rodape.php';
    }

    public function editar() {
        $id = $_GET['id'];
        $pdo = getConnection();
        $stmt = $pdo->prepare("SELECT * FROM 
                                alunos 
                                WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch(PDO::FETCH_ASSOC);
        $alunos = ['id' => $linha['id'], 
                            'nome' => $linha['nome'], 
                            'email' => $linha['email'],
                            'senha' => $linha['senha']];
        
        include '../_cabecalho.php';
        include 'FormAluno.php';
        include '../_rodape.php';
    }

    public function salvar() {
        $pdo = getConnection();
        if ($_POST['id']=="") {
            $stmt = $pdo->prepare("INSERT INTO 
                                alunos (nome, email, senha) 
                                VALUES (:nome, :email, :senha)");
            $stmt->execute([
                ':nome' => $_POST['nome'],
                ':email' => $_POST['email'],
                ':senha' => $_POST['senha'],
                
            ]);
        } else { 
            $stmt = $pdo->prepare("UPDATE alunos SET 
                                    nome = :nome, email = :email, senha = :senha 
                                    WHERE id = :id");
            $stmt->execute([
                ':nome' => $_POST['nome'],
                ':email' => $_POST['email'],
                ':senha' => $_POST['senha'],
                ':id' => $_POST['id'] 
            ]);            
        }
        header("Location: ?acao=index");
        exit;
    }  

    public function excluir() {
        $id = $_GET['id'];
        $pdo = getConnection();
        $stmt = $pdo->prepare("DELETE FROM 
                                alunos 
                                WHERE id = :id");
        $stmt->execute([':id' => $id]);
        header("Location: ?acao=index");
        exit;
    }


}
