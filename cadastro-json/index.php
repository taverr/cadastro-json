<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Cadastro de usuários (JSON)</h1>

    <form action="salvar.php" method="post">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required> <br>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required> <br>
        <button type="submit">Cadastrar</button>
    </form>

    <hr>

    <h2>Usuários encontrados:</h2>

    <table border="1">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $arquivo = 'usuarios.json';

                if(file_exists($arquivo)){
                    $conteudoJson = file_get_contents($arquivo);
                    $dados = json_decode($conteudoJson, true);

                    if($dados && count($dados) > 0){
                        foreach($dados as $indice => $usuario){
                            echo"<tr>
                                    <td>" . ($indice + 1) . "</td>
                                    <td>" . htmlspecialchars($usuario['nome']) . "</td>
                                    <td>" . htmlspecialchars($usuario['email']) . "</td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>Nenhum usuário cadastrado.</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>Nenhum usuário cadastrado.</td></tr>";
                }
            ?>
        </tbody>
    </table>
    
</body>
</html>