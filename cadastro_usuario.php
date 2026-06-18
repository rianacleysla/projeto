<?php
    include "conexao.php";

    $erro = ""; 

    if(isset($_POST['inserir'])):

        $email = $_POST['email'];
        $senha = $_POST['senha'];

        $senhavalida = preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $senha);
        $emailvalido = filter_var($email, FILTER_VALIDATE_EMAIL);

    if($emailvalido && $senhavalida){

        $senha_crip = password_hash($senha, PASSWORD_DEFAULT);
        global $conexao;
        $stmt = mysqli_prepare($conexao, "INSERT INTO usuario (email, senha) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $emailvalido, $senha_crip);
        $sql = mysqli_stmt_execute($stmt);

        if($sql){
            header("Location: login.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar: " . mysqli_error($conexao);
        }
    } else {
        if(!$senhavalida){
            $erro = "A senha deve ter no mínimo 8 caracteres, letra maiúscula, minúscula, número e símbolo.";
        } else {
            $erro = "E-mail inválido!";
        }
    }
    endif;
?>
<html>
<head>
    <title>Cadastrar Usuário</title>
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
            width: 320px;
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
            color: #000000;
        }

        input:focus{
            border-color: gold;
        }

        .error-box {
            background-color: rgba(10, 31, 68, 0.8); 
            border: 1px solid #d4af37; 
            padding: 12px;
            border-radius: 6px;
            margin-top: 15px; 
            text-align: center;
        }

        .error-text {
            color: #ffffff !important;
            font-size: 14px;
            line-height: 1.4;
            display: block;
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
        }

        button:hover{
            background-color: #c19b2e;
        }

        .btn-voltar {
            text-align: center;
            margin-top: 15px;
            color: #d4af37;
            text-decoration: none;
            font-size: 16px;
            transition: color 0.3s;
        }

        .btn-voltar:hover {
            color: #ffffff;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h2>CADASTRAR USUÁRIO</h2>
    
    <form method="post" action="">
        
        <label>E-mail:</label>
        <input name="email" type="text" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" autocomplete="off">

        <label>Senha:</label>
        <input type="password" name="senha" autocomplete="off">

        <?php if(!empty($erro)): ?>
            <div class="error-box">
                <span class="error-text"><?= htmlspecialchars($erro) ?></span>
            </div>
        <?php endif; ?>

        <button type="submit" name="inserir">CADASTRAR</button>
        
        <a href="index.php" class="btn-voltar">Voltar para a Página Inicial</a>
    </form>
</body>
</html>