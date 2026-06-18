<?php
    include "conexao.php";

    $mensagem = "";
    if(isset($_POST['inserir'])){
    global $conexao;
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $codigo = mysqli_real_escape_string($conexao, $_POST['codigo']);
    $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);

    $sql = mysqli_query($conexao, "INSERT INTO produto (nome, codigo, descricao)VALUES ('$nome','$codigo','$descricao')");

    if($sql){
        $mensagem = "Produto cadastrado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>CADASTRAR PRODUTO</title>

    <style>
        body{
            background-color: #0a1f44;
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }

        h2{
            color: #d4af37;
            text-align: center;
            margin-bottom: 20px;
        }

        form{
            background-color: #112b5c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            display: flex;
            flex-direction: column;
            width: 300px;
        }

        label{
            color: #d4af37;
            margin-top: 10px;
        }

        input{
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #d4af37;
            border-radius: 5px;
            outline: none;
            background-color: #f5f5f5;
        }

        input:focus{
            border-color: gold;
        }

        button{
            margin-top: 20px;
            padding: 10px;
            background-color: #d4af37;
            color: #0a1f44;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover{
            background-color: #c19b2e;
        }

        .btn-voltar {
            text-align: center;
            margin-top: 15px;
            color: #d4af37;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .btn-voltar:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .mensagem{
            margin-top: 15px;
            padding: 10px;
            background-color: #d4af37;
            color: #0a1f44;
            border-radius: 5px;
            text-align: center;
            width: 300px;
            font-weight: bold;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
        }
    </style>
</head>

<body>

    <h2>CADASTRAR PRODUTO</h2>

    <form method="post">

        <label>Nome do produto:</label>
        <input name="nome" type="text" required>

        <label>Código:</label>
        <input name="codigo" type="text" required>

        <label>Descrição:</label>
        <input name="descricao" type="text" required>

        <button type="submit" name="inserir">CADASTRAR</button>

        <a href="index.php" class="btn-voltar">Voltar para a Página Inicial</a>

    </form>

    <?php
    if(!empty($mensagem)){
        echo "<div class='mensagem'>$mensagem</div>";
    }
    ?>
</body>
</html>