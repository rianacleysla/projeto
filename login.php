<html>
<head>
    <title>Login do Usuário</title>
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

        button{
            margin-top: 20px;
            padding: 10px;
            background-color: #d4af37;
            color: #0a1f44;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-bottom: 15px;
        }

        button:hover{
            background-color: #c19b2e;
        }

        .links-container {
            border-top: 1px solid rgba(212, 175, 55, 0.2); 
            padding-top: 15px;
            margin-top: 5px;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .links-container p {
            margin: 0;
            color: #e0e6ed; 
            font-size: 16px;
        }

        .links-container a {
            color: #d4af37; 
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease, text-shadow 0.2s ease;
        }

        .links-container a:hover {
            color: #fff; 
            text-shadow: 0 0 8px rgba(212, 175, 55, 0.6);
            text-decoration: underline;
        }

        .error-box {
            background-color: rgba(10, 31, 68, 0.8);
            border: 1px solid #d4af37;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }

        .error-text {
            color: #ffffff !important;
            font-size: 14px;
            display: block;
        }
    </style>
</head>
<body>
    <h2>LOGIN DO USUÁRIO</h2>
    
    <form method="post" action="">
        
        <?php if(!empty($erro)): ?>
            <div class="error-box">
                <span class="error-text"><?= htmlspecialchars($erro) ?></span>
            </div>
        <?php endif; ?>
        
        <label>E-mail:</label>
        <input name="email" type="text" autocomplete="off" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">

        <label>Senha:</label>
        <input type="password" name="senha" autocomplete="off">

        <button type="submit" name="Confirmar">LOGIN</button>

        <div class="links-container">
            <p>Não tem conta? <a href="cadastro_usuario.php">Cadastre-se!</a></p>
            <p><a href="esqueci_senha.php">Esqueci minha senha</a></p>
        </div>
    </form>
</body>
</html>
<?php
include "conexao.php";

$erro = "";

if (isset($_POST['Confirmar'])) {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = filter_input(INPUT_POST, 'senha', FILTER_DEFAULT);

    global $conexao;
    $stmt = mysqli_prepare($conexao, "SELECT * FROM usuario WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $sql = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($sql) > 0) {
        $usuario = mysqli_fetch_assoc($sql);

        if (password_verify($senha, $usuario['senha'])) {
            header("Location: index.php");
            exit;
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "Usuário não encontrado!";
    }
}
?>