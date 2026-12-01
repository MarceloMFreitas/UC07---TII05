<?php
/*echo'<pre>';
print_r($_POST);
echo'</pre>';   
exit;*/


    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ../cadastro.php');
        exit;
    }

    require_once '../config/conexao.php'; 

    $nome = trim($_POST['nome'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $senha = trim($_POST['senha'] ?? '');
    $confirmar_senha = trim($_POST['confirma-senha'] ?? '');

    $cep = preg_replace('/\D/', '', $_POST['cep'] ?? '');
    $logradouro = trim($_POST['logradouro'] ?? '');
    $bairro = trim($_POST['bairro'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $uf = strtoupper(trim($_POST['uf'] ?? ''));

    if (empty($nome) || empty($email) || empty($senha) || empty($confirmar_senha) || empty($cep) || empty($logradouro) || empty($bairro) || empty($cidade) || empty($uf)) {
        header('Location: ../cadastro.php?erro=campos_obrigatorios');
        exit;
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ../cadastro.php?erro=email_invalido');
        exit;
    }

    if(strlen($senha) < 6) {
        header('Location: ../cadastro.php?erro=senha_curta');
        exit;
    }

    if(strlen($cep) !== 8 || strlen($uf) !== 2) {
        header('Location: ../cadastro.php?erro=endereco_invalido');
        exit;
    }

    try{

        $sqlVerifica = "SELECT id FROM usuarios WHERE email = :email limit 1";
        $smtVerifica = $pdo->prepare($sqlVerifica);
        $smtVerifica-> execute([':email' => $email]);

        if($smtVerifica->fetch()){
            header('Location: ../cadastro.php?erro=email_existente');
            exit;
        }

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sqlInsert = "INSERT INTO usuarios (nome, email, senha, cep, logradouro, bairro, localidade, uf) VALUES (:nome, :email, :senha, :cep, :logradouro, :bairro, :cidade, :uf)";
        $smtInsert = $pdo->prepare($sqlInsert);
        $smtInsert->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':senha' => $senhaHash,
            ':cep' => $cep,
            ':logradouro' => $logradouro,
            ':bairro' => $bairro,
            ':cidade' => $cidade,
            ':uf' => $uf
        ]);
        header('Location: ../login.php?sucesso=cadastro');
        exit;


    }
    catch(PDOException $erro){
        error_log('Erro no cadastro do usuário : ' . $erro->getMessage());
        header('Location: ../cadastro.php?erro=sistema');
        exit;
    }
