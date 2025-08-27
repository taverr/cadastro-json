<?php
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';

        if(empty($nome) || empty($email)) {
            header("Location: index.php");
            exit();
        }

        $arquivo = 'usuarios.json';
        $dadosAtuais = [];

        if(file_exists($arquivo)){
            $conteudoJson = file_get_contents($arquivo);
            $dadosAtuais = json_decode($conteudoJson, true);
        }

        $dadosAtuais[] = [
            'nome' => $nome,
            'email' => $email
        ];

        $novoConteudoJson = json_encode($dadosAtuais, JSON_PRETTY_PRINT);

        file_put_contents($arquivo, $novoConteudoJson);

        header("Location: index.php");
        exit();
    } else {
        header("Location: index.php");
        exit();
    }
?>