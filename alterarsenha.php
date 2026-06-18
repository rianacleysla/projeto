<?php
    session_start();
    include "conexao.php";

    global $conexao;

    $erro    = "";
    $sucesso = false;

    $email = $_SESSION['email_recuperacao'] ?? null;

    if (!$email) {
        $erro = "Sessão expirada. Solicite o código novamente.";
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $codigo    = trim(filter_input(INPUT_POST, 'codigo', FILTER_DEFAULT) ?? '');
        $senha     = filter_input(INPUT_POST, 'senha', FILTER_DEFAULT);
        $confirmar = filter_input(INPUT_POST, 'confirmar', FILTER_DEFAULT);

        $senhavalida = preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $senha);

        $stmt = mysqli_prepare(
            $conexao,
            "SELECT email FROM usuario WHERE email = ? AND token_reset = ? AND token_expira > NOW() LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "ss", $email, $codigo);
        mysqli_stmt_execute($stmt);
        $usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if (!$usuario) {
            $erro = "Código inválido ou expirado.";
        } elseif (!$senhavalida) {
            $erro = "A senha deve ter no mínimo 8 caracteres, letra maiúscula, minúscula, número e símbolo.";
        } elseif ($senha !== $confirmar) {
            $erro = "As senhas não coincidem.";
        } else {
            $senha_crip = password_hash($senha, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(
                $conexao,
                "UPDATE usuario SET senha = ?, token_reset = NULL, token_expira = NULL WHERE email = ?"
            );
            mysqli_stmt_bind_param($stmt, "ss", $senha_crip, $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            unset($_SESSION['email_recuperacao']);
            $sucesso = true;
        }
    }
?>
<html>
<head>
    <title>Redefinir Senha</title>
    <style>
        body{
            background-color: #0a1f44;
            font-family: "Times New Roman", Times, serif;
            margin: 0; padding: 0;
            display: flex; justify-content: center; align-items: center;
            height: 100vh; flex-direction: column;
        }
        h2{ color: #d4af37; text-align: center; margin-bottom: 20px; }
        form, .painel{
            background-color: #112b5c; padding: 30px; border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            display: flex; flex-direction: column; width: 320px;
        }
        label{ color: #d4af37; margin-top: 10px; }
        input{
            padding: 10px; margin-top: 5px; border: 1px solid #d4af37;
            border-radius: 5px; outline: none; background-color: #f5f5f5; color: #000;
        }
        input:focus{ border-color: gold; }
        button{
            margin-top: 20px; padding: 10px; background-color: #d4af37;
            color: #0a1f44; border: none; border-radius: 5px; cursor: pointer;
            font-weight: bold; margin-bottom: 15px;
        }
        button:hover{ background-color: #c19b2e; }
        .msg-box{
            background-color: rgba(10, 31, 68, 0.8); border: 1px solid #d4af37;
            padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center;
        }
        .msg-text{ color: #fff; font-size: 14px; display: block; }
        .info{ color: #e0e6ed; font-size: 13px; margin-top: 8px; text-align: center; }
        .btn-voltar{
            text-align: center; margin-top: 5px; color: #d4af37;
            text-decoration: none; font-size: 16px;
        }
        .btn-voltar:hover{ color: #fff; text-decoration: underline; }
    </style>
    
    <?php if ($sucesso): ?>
    <script>
        setTimeout(function() {
            window.location.href = "index.php"; 
        }, 3000);
    </script>
    <?php endif; ?>
</head>
<body>
    <h2>REDEFINIR SENHA</h2>

    <?php if ($sucesso): ?>
        <div class="painel">
            <div class="msg-box">
                <span class="msg-text">Senha alterada com sucesso!</span>
            </div>
            <p class="info">Redirecionando para a página inicial...</p>
        </div>

    <?php else: ?>
        <form method="post" action="">

            <?php if(!empty($erro)): ?>
                <div class="msg-box">
                    <span class="msg-text"><?= htmlspecialchars($erro) ?></span>
                </div>
            <?php endif; ?>

            <p class="info">Enviamos um código para <strong><?= htmlspecialchars($email) ?></strong>.</p>

            <label>Código de confirmação:</label>
            <input type="text" name="codigo" inputmode="numeric" autocomplete="off">

            <label>Nova senha:</label>
            <input type="password" name="senha" autocomplete="off">

            <label>Confirmar nova senha:</label>
            <input type="password" name="confirmar" autocomplete="off">

            <button type="submit">ALTERAR SENHA</button>

            <a href="mudarsenha.php" class="btn-voltar">Reenviar código</a>
        </form>
    <?php endif; ?>
</body>
</html>