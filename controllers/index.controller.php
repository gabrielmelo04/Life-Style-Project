<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    //Validação
    $validacoes = [];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $idade = $_POST['idade'];
    $captcha = $_POST['captcha'];

    if ($captcha != '7') {
        $validacoes[] = "Resposta do captcha incorreta.";
    }

    if (strlen($nome) == 0) {
        $validacoes[] = "O campo nome é obrigatório.";
    }

    if (strlen($email) == 0) {
        $validacoes[] = "O campo e-mail é obrigatório.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $validacoes[] = "O e-mail informado não é válido.";
    }

    if (strlen($telefone) == 0) {
        $validacoes[] = "O campo telefone é obrigatório.";
    }

    if (strlen($idade) == 0) {
        $validacoes[] = "O campo idade é obrigatório.";
    }

    if($idade < 18 && $idade > 0) {
        $validacoes[] = "Você não é maior de idade.";
    }

    if($idade > 120 && $idade > 0) {
        $validacoes[] = "Idade inválida.";
    }

    if (sizeof($validacoes) > 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'validacoes' => $validacoes]);
        exit();
    }

    // Se passou nas validações
    $_SESSION['toast'] = [
        'type' => 'success',
        'message' => 'Usuário cadastrado com sucesso!'
    ];
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);

    $db = $DB;

    $result = $DB->query(
        query: "insert into usuarios (nome, email, telefone, idade) values (:nome, :email, :telefone, :idade)",
        params: [
            'nome' => $nome,
            'email' => $email,
            'telefone' => $telefone,
            'idade' => $idade
        ],
    );

    exit();
}

view('index');
?>